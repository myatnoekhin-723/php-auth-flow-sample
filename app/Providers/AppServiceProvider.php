<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
     * Bootstrap any application services (runs on every request, at startup).
     */
    public function boot(): void
    {
        // APPROACH 2: a Gate, a named yes/no rule about the current user.
        // Laravel passes in the logged-in user; a guest is automatically denied.
        // Use it anywhere:
        //   in Blade:        @can('access-admin') ... @endcan
        //   in a controller: Gate::authorize('access-admin');   (throws 403 if false)
        //   on a route:      ->can('access-admin')
        Gate::define('access-admin', fn (User $user) => $user->isAdmin());
    }
}
