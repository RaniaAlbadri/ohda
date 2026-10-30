<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $incomingRequests = BorrowRequest::query()
            ->whereHas('item', function ($query) use ($user) {
                $query->where('owner_id', $user->id);
            });

        $stats = [
            'items' => $user->items()->count(),

            'pending_incoming' => (clone $incomingRequests)
                ->where('status', 'pending')
                ->count(),

            'active_borrowings' => BorrowRequest::query()
                ->where('borrower_id', $user->id)
                ->where('status', 'active')
                ->count(),

            'completed_borrowings' => BorrowRequest::query()
                ->where('borrower_id', $user->id)
                ->where('status', 'completed')
                ->count(),

            'overdue_borrowings' => BorrowRequest::query()
                ->where('borrower_id', $user->id)
                ->where('status', 'active')
                ->where('end_date', '<', today()->toDateString())
                ->count(),

            'overdue_lendings' => (clone $incomingRequests)
                ->where('status', 'active')
                ->where('end_date', '<', today()->toDateString())
                ->count(),
        ];

        $recentBorrowings = BorrowRequest::query()
            ->where('borrower_id', $user->id)
            ->with('item')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBorrowings'));
    }
}
