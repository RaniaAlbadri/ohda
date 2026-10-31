<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\AdminAction;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->withCount('items')
            ->latest()
            ->paginate(15);

        $recentActions = AdminAction::query()
            ->whereIn('action', ['suspend_user', 'activate_user'])
            ->with('admin')
            ->latest('id')
            ->limit(10)
            ->get();

        return view(
            'admin.users.index',
            compact('users', 'recentActions')
        );
    }

    public function updateStatus(
        Request $request,
        User $user
    ): RedirectResponse {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['active', 'suspended']),
            ],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'status.required' => 'حددي حالة الحساب.',
            'status.in' => 'حالة الحساب غير صحيحة.',
            'reason.required' => 'اكتبي سبب تغيير حالة الحساب.',
            'reason.string' => 'السبب يجب أن يكون نصاً.',
            'reason.max' => 'السبب يجب ألا يتجاوز 1000 حرف.',
        ]);

        DB::transaction(function () use ($request, $user, $data) {
            $targetUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $targetUser->id === $request->user()->id
                || $targetUser->role === 'admin'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'لا يمكن تغيير حالة حساب مشرف من هذه الشاشة.',
                ]);
            }

            if ($data['status'] === 'suspended') {
                // نقفل الأدوات المرتبطة بالطلبات المفتوحة قبل فحصها.
                $borrowedItemIds = BorrowRequest::query()
                    ->where('borrower_id', $targetUser->id)
                    ->whereIn('status', ['pending', 'approved', 'active'])
                    ->pluck('item_id');

                Item::query()
                    ->where(function ($query) use ($targetUser, $borrowedItemIds) {
                        $query->where('owner_id', $targetUser->id)
                            ->orWhereIn('id', $borrowedItemIds);
                    })
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $hasOpenRequests = BorrowRequest::query()
                    ->whereIn('status', ['pending', 'approved', 'active'])
                    ->where(function ($query) use ($targetUser) {
                        $query->where('borrower_id', $targetUser->id)
                            ->orWhereHas('item', function ($itemQuery) use ($targetUser) {
                                $itemQuery->where('owner_id', $targetUser->id);
                            });
                    })
                    ->exists();

                if ($hasOpenRequests) {
                    throw ValidationException::withMessages([
                        'status' => 'لا يمكن تعليق هذا الحساب حالياً: '
                            . 'عنده طلبات مفتوحة أو استعارات لم تكتمل. '
                            . 'يجب معالجة الطلبات وإرجاع الأدوات أولاً.',
                    ]);
                }
            }

            if ($targetUser->status === $data['status']) {
    return;
}

        $targetUser->status = $data['status'];
        $targetUser->save();

        AdminAction::create([
            'admin_id' => $request->user()->id,
            'target_user_id' => $targetUser->id,
            'target_user_name' => $targetUser->name,
            'action' => $data['status'] === 'suspended'
                ? 'suspend_user'
                : 'activate_user',
            'reason' => $data['reason'],
        ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم تحديث حالة الحساب.');
    }
}
