<?php

namespace App\Policies;

use App\Models\BorrowRequest;
use App\Models\User;

class BorrowRequestPolicy
{
    public function decide(User $user, BorrowRequest $borrowRequest): bool
    {
        return $user->id === $borrowRequest->item->owner_id;
    }

    public function recordHandover(
        User $user,
        BorrowRequest $borrowRequest
    ): bool {
        return $user->id === $borrowRequest->item->owner_id;
    }

    public function cancel(
        User $user,
        BorrowRequest $borrowRequest
    ): bool {
        if ($borrowRequest->status === 'pending') {
            return $user->id === $borrowRequest->borrower_id;
        }

        if ($borrowRequest->status === 'approved') {
            return $user->id === $borrowRequest->borrower_id
                || $user->id === $borrowRequest->item->owner_id;
        }

        return false;
    }

    public function review(
        User $user,
        BorrowRequest $borrowRequest
    ): bool {
        return $user->id === $borrowRequest->borrower_id
            && $borrowRequest->status === 'completed';
    }
}
