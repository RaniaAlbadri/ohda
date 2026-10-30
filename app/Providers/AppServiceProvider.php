<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\BorrowRequest;
use App\Observers\BorrowRequestObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        BorrowRequest::observe(BorrowRequestObserver::class);
    }
}
