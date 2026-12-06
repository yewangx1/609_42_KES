<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination::default');

        Gate::define('destroy-account', function (User $user) {
            return $user->is_admin;
        });

        Gate::define('edit-account', function (User $user) {
            return $user->is_admin;
        });
    }
}