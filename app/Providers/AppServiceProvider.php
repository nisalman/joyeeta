<?php

namespace App\Providers;

use App\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('isSuperAdmin', fn (User $user) => $user->isSuperAdmin());
        Gate::define('isAdmin', fn (User $user) => $user->user_role_id == User::ADMIN);
        Gate::define('isOperator', fn (User $user) => $user->user_role_id == User::OPERATOR);
        Gate::define('manageStores', fn (User $user) => in_array($user->user_role_id, [User::SUPER_ADMIN, User::ADMIN]));
    }
}
