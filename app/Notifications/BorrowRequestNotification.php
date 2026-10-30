<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BorrowRequestNotification extends Notification
{
    public function __construct(
        public string $message,
        public int $requestId,
        public string $targetRoute
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'borrow_request_id' => $this->requestId,
            'target_route' => $this->targetRoute,
        ];
    }
}
