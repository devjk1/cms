<?php

namespace App\Providers;

use App\Models\Page;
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
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });
        Gate::define('access control panel', function (User $user) {
            return $user->can('access control panel');
        });
        Gate::define('manage files', function (User $user) {
            return $user->can('manage files');
        });
        Gate::define('import db', function (User $user) {
            return $user->can('import db');
        });
        Gate::define('export db', function (User $user) {
            return $user->can('export db');
        });
        Gate::define('publish-page', function (User $user, Page $page) {
            if ($user->can('publish all pages')) {
                return true;
            }
            if ($user->can('publish own pages') && $user->id === $page->user_id) {
                return true;
            }
            return false;
        });
        Gate::define('unpublish-page', function (User $user, Page $page) {
            if ($user->can('unpublish all pages')) {
                return true;
            }
            if ($user->can('unpublish own pages') && $user->id === $page->user_id) {
                return true;
            }
            return false;
        });
        Gate::define('publish about', function (User $user) {
            return $user->hasRole('Super Admin') ? true : null;
        });
        Gate::define('unpublish about', function (User $user) {
            return $user->hasRole('Super Admin') ? true : null;
        });
    }
}
