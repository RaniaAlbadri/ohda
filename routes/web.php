<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::view('/', 'welcome')->name('home');

Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])
    ->middleware('throttle:3,10')
    ->name('contact.store');

Route::get('/items', [ItemController::class, 'index'])
    ->middleware('auth')
    ->name('items.index');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/items/create', [ItemController::class, 'create'])
    ->middleware('auth')
    ->name('items.create');

Route::post('/items', [ItemController::class, 'store'])
    ->middleware('auth')
    ->name('items.store');

Route::get('/items/{item}', [ItemController::class, 'show'])
    ->middleware('auth')
    ->whereNumber('item')
    ->name('items.show');

    Route::get('/my-items', [ItemController::class, 'mine'])
    ->middleware('auth')
    ->name('items.mine');

Route::get('/items/{item}/edit', [ItemController::class, 'edit'])
    ->middleware('auth')
    ->whereNumber('item')
    ->name('items.edit');

Route::patch('/items/{item}', [ItemController::class, 'update'])
    ->middleware('auth')
    ->whereNumber('item')
    ->name('items.update');

Route::get('/my-borrowings', [BorrowRequestController::class, 'index'])
    ->middleware('auth')
    ->name('borrow-requests.index');

Route::post('/items/{item}/borrow-requests', [BorrowRequestController::class, 'store'])
    ->middleware('auth')
    ->whereNumber('item')
    ->name('borrow-requests.store');

Route::get('/incoming-requests', [BorrowRequestController::class, 'incoming'])
    ->middleware('auth')
    ->name('borrow-requests.incoming');

Route::patch('/borrow-requests/{borrowRequest}/approve', [BorrowRequestController::class, 'approve'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('borrow-requests.approve');

Route::patch('/borrow-requests/{borrowRequest}/reject', [BorrowRequestController::class, 'reject'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('borrow-requests.reject');

Route::post('/borrow-requests/{borrowRequest}/pickup', [BorrowRequestController::class, 'pickup'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('borrow-requests.pickup');

Route::post('/borrow-requests/{borrowRequest}/return', [BorrowRequestController::class, 'returnItem'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('borrow-requests.return');

Route::patch('/borrow-requests/{borrowRequest}/cancel', [BorrowRequestController::class, 'cancel'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('borrow-requests.cancel');

Route::post('/borrow-requests/{borrowRequest}/review', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('reviews.store');

Route::patch('/items/{item}/status', [ItemController::class, 'changeStatus'])
    ->middleware('auth')
    ->whereNumber('item')
    ->name('items.status');

Route::get('/notifications', [NotificationController::class, 'index'])
    ->middleware('auth')
    ->name('notifications.index');

Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])
    ->middleware('auth')
    ->name('notifications.read-all');

Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
    ->middleware('auth')
    ->whereUuid('notification')
    ->name('notifications.read');

Route::middleware(['auth', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
    });

Route::middleware(['auth', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/categories', [AdminCategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [AdminCategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])
            ->whereNumber('category')
            ->name('categories.edit');

        Route::patch('/categories/{category}', [AdminCategoryController::class, 'update'])
            ->whereNumber('category')
            ->name('categories.update');

        Route::delete('/categories/unused', [AdminCategoryController::class, 'destroyAllUnused'])
            ->name('categories.destroy-unused');

        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
            ->whereNumber('category')
            ->name('categories.destroy');

        Route::get('/items', [AdminItemController::class, 'index'])
            ->name('items.index');

        Route::patch('/items/{item}/visibility', [AdminItemController::class, 'visibility'])
            ->whereNumber('item')
            ->name('items.visibility');

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])
            ->whereNumber('user')
            ->name('users.status');
    });


Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
    ->middleware('auth')
    ->name('notifications.destroy-all');

Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
    ->middleware('auth')
    ->whereUuid('notification')
    ->name('notifications.destroy');

Route::delete('/incoming-requests/dismiss-all', [BorrowRequestController::class, 'dismissAllIncoming'])
    ->middleware('auth')
    ->name('borrow-requests.incoming.dismiss-all');

Route::delete('/incoming-requests/{borrowRequest}/dismiss', [BorrowRequestController::class, 'dismissIncoming'])
    ->middleware('auth')
    ->whereNumber('borrowRequest')
    ->name('borrow-requests.incoming.dismiss');
