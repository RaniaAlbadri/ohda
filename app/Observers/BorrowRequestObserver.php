<?php

namespace App\Observers;

use App\Models\BorrowRequest;
use App\Notifications\BorrowRequestNotification;

class BorrowRequestObserver
{
    public function created(BorrowRequest $borrowRequest): void
    {
        $borrowRequest->events()->create([
            'actor_id' => $borrowRequest->borrower_id,
            'event_type' => 'created',
            'from_status' => null,
            'to_status' => $borrowRequest->status,
            'note' => 'تم إرسال طلب الاستعارة.',
        ]);

        $borrowRequest->loadMissing(['item.owner', 'borrower']);

        $borrowRequest->item->owner->notify(
            new BorrowRequestNotification(
                message: 'طلب جديد من '
                    . $borrowRequest->borrower->name
                    . ' لاستعارة: '
                    . $borrowRequest->item->name,
                requestId: $borrowRequest->id,
                targetRoute: 'borrow-requests.incoming'
            )
        );
    }

    public function updated(BorrowRequest $borrowRequest): void
    {
        if (! $borrowRequest->wasChanged('status')) {
            return;
        }

        $labels = [
            'approved' => 'مقبول — بانتظار التسليم',
            'rejected' => 'مرفوض',
            'cancelled' => 'ملغي',
            'active' => 'قيد الاستعارة',
            'completed' => 'مكتمل',
            'expired' => 'انتهت مهلة الطلب',
        ];

        $label = $labels[$borrowRequest->status] ?? null;

        if ($label === null) {
            return;
        }

        $note = match ($borrowRequest->status) {
            'cancelled' => $borrowRequest->cancellation_reason,
            'rejected', 'expired' => $borrowRequest->owner_note,
            default => null,
        };

        $borrowRequest->events()->create([
            'actor_id' => $borrowRequest->status === 'expired'
                ? null
                : auth()->id(),
            'event_type' => 'status_changed',
            'from_status' => $borrowRequest->getOriginal('status'),
            'to_status' => $borrowRequest->status,
            'note' => $note,
        ]);

        $borrowRequest->loadMissing(['item.owner', 'borrower']);

        $message = 'الطلب رقم '
            . $borrowRequest->id
            . ' للأداة «'
            . $borrowRequest->item->name
            . '» أصبح: '
            . $label;

        $borrowRequest->borrower->notify(
            new BorrowRequestNotification(
                message: $message,
                requestId: $borrowRequest->id,
                targetRoute: 'borrow-requests.index'
            )
        );

        $borrowRequest->item->owner->notify(
            new BorrowRequestNotification(
                message: $message,
                requestId: $borrowRequest->id,
                targetRoute: 'borrow-requests.incoming'
            )
        );
    }
}
