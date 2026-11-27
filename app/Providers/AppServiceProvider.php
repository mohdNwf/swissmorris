<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Root user and the "administrator" role pass every permission check
        Gate::before(function ($user, $ability) {
            return ($user->isRoot() || $user->hasRole('administrator')) ? true : null;
        });

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // Favicon for the frontend and admin layouts
        View::composer([
            'frontend::layouts.master',
            'backend::layouts.admin',
            'backend::auth.login',
        ], function ($view) {
            $view->with('faviconUrl', asset('favicon.ico'));
        });
    }
}
