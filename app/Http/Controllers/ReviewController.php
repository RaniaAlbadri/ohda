<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function store(
        Request $request,
        BorrowRequest $borrowRequest
    ): RedirectResponse {
        Gate::authorize('review', $borrowRequest);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'اختاري درجة التقييم.',
            'rating.integer' => 'التقييم يجب أن يكون عدداً صحيحاً.',
            'rating.between' => 'التقييم يكون من 1 إلى 5.',
            'comment.string' => 'التعليق يجب أن يكون نصاً.',
            'comment.max' => 'التعليق يجب ألا يتجاوز 1000 حرف.',
        ]);

        DB::transaction(function () use ($borrowRequest, $data) {
            $lockedRequest = BorrowRequest::query()
                ->whereKey($borrowRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            Gate::authorize('review', $lockedRequest);

            if ($lockedRequest->review()->exists()) {
                throw ValidationException::withMessages([
                    'rating' => 'سبق أن قيّمت هذه الاستعارة.',
                ]);
            }

            $lockedRequest->review()->create($data);
        });

        return redirect()
            ->route('borrow-requests.index')
            ->with('success', 'تم حفظ تقييمك، شكراً لمشاركة تجربتك.');
    }
}
