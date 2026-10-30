<?php

namespace App\Console\Commands;

use App\Models\BorrowRequest;
use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpirePendingBorrowRequests extends Command
{
    protected $signature = 'borrow-requests:expire';

    protected $description = 'Expire pending requests whose start date has passed';

    public function handle(): int
    {
        $today = today()->toDateString();
        $expiredCount = 0;

        BorrowRequest::query()
            ->where('status', 'pending')
            ->where('start_date', '<', $today)
            ->select(['id', 'item_id'])
            ->chunkById(100, function ($requests) use ($today, &$expiredCount) {
                foreach ($requests as $candidate) {
                    $expired = DB::transaction(function () use ($candidate, $today) {
                        // نقفل الأداة أولاً، مثل بقية عمليات الطلبات.
                        Item::query()
                            ->whereKey($candidate->item_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $borrowRequest = BorrowRequest::query()
                            ->whereKey($candidate->id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        // نعيد التحقق؛ ممكن المالك اتخذ قراراً أثناء التشغيل.
                        if (
                            $borrowRequest->status !== 'pending'
                            || $borrowRequest->start_date->toDateString() >= $today
                        ) {
                            return false;
                        }

                        $borrowRequest->status = 'expired';
                        $borrowRequest->owner_note =
                            'انتهت مهلة الطلب لأن تاريخ بدايته فات بدون موافقة.';
                        $borrowRequest->save();

                        return true;
                    });

                    if ($expired) {
                        $expiredCount++;
                    }
                }
            });

        $this->info("Expired requests: {$expiredCount}");

        return self::SUCCESS;
    }
}
