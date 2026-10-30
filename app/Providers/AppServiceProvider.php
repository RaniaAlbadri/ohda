<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\BorrowRequest;
use App\Observers\BorrowRequestObserver;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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

        Gate::define('access-admin', function (User $user): bool {
            return $user->role === 'admin';
        });
    }
}
