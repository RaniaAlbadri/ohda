<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'items' => Item::count(),
            'categories' => Category::count(),
            'requests' => BorrowRequest::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
