<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowRequest;
use App\Models\BorrowRequest;
use App\Models\Item;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BorrowRequestController extends Controller
{
    public function index(Request $request): View
    {
        $borrowRequests = BorrowRequest::query()
            ->where('borrower_id', $request->user()->id)
            ->with(['item', 'handoverRecords', 'review', 'events.actor'])
            ->latest()
            ->paginate(10);

        return view('borrow-requests.index', compact('borrowRequests'));
    }

    public function store(
        StoreBorrowRequest $request,
        Item $item
    ): RedirectResponse {
        $data = $request->validated();

        DB::transaction(function () use ($request, $item, $data) {
            $lockedItem = Item::query()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $lockedItem->owner_id === $request->user()->id,
                403
            );

            if (
                $request->user()->fresh()->status !== 'active'
                || $lockedItem->owner->status !== 'active'
            ) {
                throw ValidationException::withMessages([
                    'start_date' => 'لا يمكن إرسال الطلب؛ أحد الحسابات غير فعال.',
                ]);
            }

            if (
                $lockedItem->status !== 'published'
                || $lockedItem->hidden_at !== null
            ) {
                throw ValidationException::withMessages([
                    'start_date' => 'هذه الأداة لا تستقبل طلبات حالياً.',
                ]);
            }

            $start = CarbonImmutable::parse($data['start_date']);
            $end = CarbonImmutable::parse($data['end_date']);

            // يوم البداية ويوم الإرجاع محسوبان ضمن المدة.
            $days = (int) $start->diffInDays($end) + 1;

            if ($days > $lockedItem->max_borrow_days) {
                throw ValidationException::withMessages([
                    'end_date' => 'أقصى مدة لهذه الأداة هي '
                        . $lockedItem->max_borrow_days . ' يوم.',
                ]);
            }

            $hasConflict = BorrowRequest::query()
                ->where('item_id', $lockedItem->id)
                ->whereIn('status', ['approved', 'active'])
                ->where('start_date', '<=', $data['end_date'])
                ->where('end_date', '>=', $data['start_date'])
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'start_date' => 'الأداة محجوزة خلال هذه الفترة.',
                ]);
            }

            $hasDuplicate = BorrowRequest::query()
                ->where('item_id', $lockedItem->id)
                ->where('borrower_id', $request->user()->id)
                ->where('status', 'pending')
                ->where('start_date', $data['start_date'])
                ->where('end_date', $data['end_date'])
                ->exists();

            if ($hasDuplicate) {
                throw ValidationException::withMessages([
                    'start_date' => 'عندك طلب معلّق لنفس الأداة والفترة.',
                ]);
            }

            $borrowRequest = new BorrowRequest($data);
            $borrowRequest->item_id = $lockedItem->id;
            $borrowRequest->borrower_id = $request->user()->id;
            $borrowRequest->status = 'pending';
            $borrowRequest->save();
        });

        return redirect()
            ->route('borrow-requests.index')
            ->with('success', 'تم إرسال طلبك، بانتظار موافقة صاحب الأداة.');
    }

    public function incoming(Request $request): View
    {
        $incoming = BorrowRequest::query()
            ->whereHas('item', function ($query) use ($request) {
                $query->where('owner_id', $request->user()->id);
            })
            ->whereNull('owner_dismissed_at');

        $dismissibleCount = (clone $incoming)
            ->whereIn('status', ['rejected', 'expired', 'completed', 'cancelled'])
            ->count();

        $borrowRequests = $incoming
            ->with(['item', 'borrower', 'handoverRecords', 'events.actor'])
            ->latest()
            ->paginate(10);

        return view('borrow-requests.incoming', compact('borrowRequests', 'dismissibleCount'));
    }

    public function dismissIncoming(
        Request $request,
        BorrowRequest $borrowRequest
    ): RedirectResponse {
        abort_unless(
            $borrowRequest->item()
                ->where('owner_id', $request->user()->id)
                ->exists(),
            403
        );

        $changed = BorrowRequest::query()
            ->whereKey($borrowRequest->id)
            ->whereHas('item', function ($query) use ($request) {
                $query->where('owner_id', $request->user()->id);
            })
            ->whereIn('status', [
                'rejected',
                'expired',
                'completed',
                'cancelled',
            ])
            ->whereNull('owner_dismissed_at')
            ->update([
                'owner_dismissed_at' => now(),
            ]);

        if ($changed === 0) {
            throw ValidationException::withMessages([
                'dismiss' => 'يمكن حذف الطلبات المرفوضة والمنتهية والمكتملة والملغية فقط، وقد يكون الطلب محذوفاً من الوارد مسبقاً.',
            ]);
        }

        return redirect()
            ->route('borrow-requests.incoming')
            ->with('success', 'تم حذف الطلب من الوارد عندك، مع الاحتفاظ بسجله.');
    }

    public function dismissAllIncoming(Request $request): RedirectResponse
    {
        $count = BorrowRequest::query()
            ->whereHas('item', function ($query) use ($request) {
                $query->where('owner_id', $request->user()->id);
            })
            ->whereIn('status', [
                'rejected',
                'expired',
                'completed',
                'cancelled',
            ])
            ->whereNull('owner_dismissed_at')
            ->update([
                'owner_dismissed_at' => now(),
            ]);

        return redirect()
            ->route('borrow-requests.incoming')
            ->with(
                'success',
                "تم حذف {$count} طلب من الوارد عندك، مع الاحتفاظ بالسجلات."
            );
    }

    public function approve(BorrowRequest $borrowRequest): RedirectResponse
    {
        Gate::authorize('decide', $borrowRequest);

        DB::transaction(function () use ($borrowRequest) {
            // نقفل الأداة أولاً، بنفس ترتيب القفل عند إنشاء الطلب.
            $item = Item::query()
                ->whereKey($borrowRequest->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = BorrowRequest::query()
                ->whereKey($borrowRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'decision' => 'هذا الطلب لم يعد بانتظار الموافقة.',
                ]);
            }

            if ($lockedRequest->borrower->status !== 'active') {
                throw ValidationException::withMessages([
                    'decision' => 'لا يمكن قبول طلب لحساب غير فعال.',
                ]);
            }

            if ($lockedRequest->start_date->lt(today())) {
                throw ValidationException::withMessages([
                    'decision' => 'موعد بداية هذا الطلب فات؛ لا يمكن قبوله.',
                ]);
            }

            if ($item->status !== 'published' || $item->hidden_at !== null) {
                throw ValidationException::withMessages([
                    'decision' => 'الأداة غير منشورة أو مخفية؛ لا يمكن قبول الطلب.',
                ]);
            }

            $days = (int) $lockedRequest->start_date
                ->diffInDays($lockedRequest->end_date) + 1;

            if ($days > $item->max_borrow_days) {
                throw ValidationException::withMessages([
                    'decision' => 'مدة الطلب تتجاوز الحد الحالي لاستعارة الأداة.',
                ]);
            }

            $hasConflict = BorrowRequest::query()
                ->where('item_id', $item->id)
                ->whereIn('status', ['approved', 'active'])
                ->where('start_date', '<=', $lockedRequest->end_date->toDateString())
                ->where('end_date', '>=', $lockedRequest->start_date->toDateString())
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'decision' => 'يوجد حجز مقبول يتعارض مع فترة هذا الطلب.',
                ]);
            }

            $lockedRequest->status = 'approved';
            $lockedRequest->approved_at = now();
            $lockedRequest->save();

            // رفض الطلبات المعلقة المتعارضة وتشغيل إشعاراتها.
            $conflictingRequests = BorrowRequest::query()
                ->where('item_id', $item->id)
                ->where('status', 'pending')
                ->where('start_date', '<=', $lockedRequest->end_date->toDateString())
                ->where('end_date', '>=', $lockedRequest->start_date->toDateString())
                ->lockForUpdate()
                ->get();

            foreach ($conflictingRequests as $conflictingRequest) {
                $conflictingRequest->status = 'rejected';
                $conflictingRequest->owner_note =
                    'تم قبول حجز آخر يتعارض مع هذه الفترة.';
                $conflictingRequest->save();
            }
        });

        return redirect()
            ->route('borrow-requests.incoming')
            ->with('success', 'تم قبول الطلب وحجز الفترة.');
    }

    public function reject(
        Request $request,
        BorrowRequest $borrowRequest
    ): RedirectResponse {
        Gate::authorize('decide', $borrowRequest);

        $data = $request->validate([
            'owner_note' => ['required', 'string', 'max:1000'],
        ], [
            'owner_note.required' => 'اكتب سبب رفض الطلب.',
            'owner_note.string' => 'سبب الرفض يجب أن يكون نصاً.',
            'owner_note.max' => 'سبب الرفض يجب ألا يتجاوز 1000 حرف.',
        ]);

        DB::transaction(function () use ($borrowRequest, $data) {
            Item::query()
                ->whereKey($borrowRequest->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = BorrowRequest::query()
                ->whereKey($borrowRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'decision' => 'يمكن رفض الطلبات المعلّقة فقط.',
                ]);
            }

            $lockedRequest->status = 'rejected';
            $lockedRequest->owner_note = $data['owner_note'];
            $lockedRequest->save();
        });

        return redirect()
            ->route('borrow-requests.incoming')
            ->with('success', 'تم رفض الطلب.');
    }

    public function pickup(
        Request $request,
        BorrowRequest $borrowRequest
    ): RedirectResponse {
        return $this->recordHandover($request, $borrowRequest, 'pickup');
    }

    public function returnItem(
        Request $request,
        BorrowRequest $borrowRequest
    ): RedirectResponse {
        return $this->recordHandover($request, $borrowRequest, 'return');
    }

    private function recordHandover(
        Request $request,
        BorrowRequest $borrowRequest,
        string $type
    ): RedirectResponse {
        Gate::authorize('recordHandover', $borrowRequest);

        $data = $request->validate([
            'condition' => ['required', Rule::in(['new', 'good', 'used'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'condition.required' => 'حدد حالة الأداة.',
            'condition.in' => 'اختار حالة صحيحة للأداة.',
            'notes.string' => 'الملاحظات يجب أن تكون نصاً.',
            'notes.max' => 'الملاحظات يجب ألا تتجاوز 2000 حرف.',
        ]);

        DB::transaction(function () use (
            $request,
            $borrowRequest,
            $type,
            $data
        ) {
            // كل عمليات الحجز تستخدم ترتيب القفل نفسه.
            $item = Item::query()
                ->whereKey($borrowRequest->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = BorrowRequest::query()
                ->whereKey($borrowRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($type === 'pickup') {
                if ($lockedRequest->status !== 'approved') {
                    throw ValidationException::withMessages([
                        'handover' => 'يمكن تسليم الطلب المقبول فقط.',
                    ]);
                }

                if (
                    today()->lt($lockedRequest->start_date)
                    || today()->gt($lockedRequest->end_date)
                ) {
                    throw ValidationException::withMessages([
                        'handover' => 'التسليم متاح خلال فترة الحجز فقط.',
                    ]);
                }

                if (
                    ! in_array($item->status, ['published', 'paused'], true)
                    || $item->hidden_at !== null
                ) {
                    throw ValidationException::withMessages([
                        'handover' => 'الأداة مؤرشفة أو مخفية؛ لا يمكن تسليمها.',
                    ]);
                }

                $alreadyBorrowed = BorrowRequest::query()
                    ->where('item_id', $item->id)
                    ->where('status', 'active')
                    ->exists();

                if ($alreadyBorrowed) {
                    throw ValidationException::withMessages([
                        'handover' => 'الأداة لم ترجع من الاستعارة السابقة بعد.',
                    ]);
                }

                $nextStatus = 'active';
            } else {
                if ($lockedRequest->status !== 'active') {
                    throw ValidationException::withMessages([
                        'handover' => 'يمكن تسجيل الإرجاع للاستعارة الفعالة فقط.',
                    ]);
                }

                $nextStatus = 'completed';
            }

            $lockedRequest->handoverRecords()->create([
                'recorded_by' => $request->user()->id,
                'type' => $type,
                'condition' => $data['condition'],
                'notes' => $data['notes'] ?? null,
                'occurred_at' => now(),
            ]);

            $lockedRequest->status = $nextStatus;
            $lockedRequest->save();

            // الحالة الحالية للأداة تعكس آخر فحص فعلي.
            $item->condition = $data['condition'];
            $item->save();
        });

        return redirect()
            ->route('borrow-requests.incoming')
            ->with(
                'success',
                $type === 'pickup'
                    ? 'تم تسجيل التسليم وبدأت الاستعارة.'
                    : 'تم تسجيل الإرجاع واكتملت الاستعارة.'
            );
    }

    public function cancel(
        Request $request,
        BorrowRequest $borrowRequest
    ): RedirectResponse {
        Gate::authorize('cancel', $borrowRequest);

        $data = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:1000'],
        ], [
            'cancellation_reason.required' => 'اكتب سبب إلغاء الطلب.',
            'cancellation_reason.string' => 'سبب الإلغاء يجب أن يكون نصاً.',
            'cancellation_reason.max' => 'سبب الإلغاء يجب ألا يتجاوز 1000 حرف.',
        ]);

        DB::transaction(function () use ($borrowRequest, $data) {
            Item::query()
                ->whereKey($borrowRequest->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = BorrowRequest::query()
                ->whereKey($borrowRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            // نعيد فحص الصلاحية والحالة بعد القفل.
            Gate::authorize('cancel', $lockedRequest);

            $lockedRequest->status = 'cancelled';
            $lockedRequest->cancelled_at = now();
            $lockedRequest->cancellation_reason = $data['cancellation_reason'];
            $lockedRequest->save();
        });

        return back()->with('success', 'تم إلغاء الطلب بنجاح.');
    }
}
