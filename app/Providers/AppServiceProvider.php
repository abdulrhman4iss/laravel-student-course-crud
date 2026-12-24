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
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Authorization gates (also used with @can in the views):
        // Admin = everything, Teacher = students + enrollments (no delete,
        // courses view-only), Viewer = view only.
        Gate::define('manage-students', fn (User $u) => $u->isAdmin() || $u->isTeacher());
        Gate::define('manage-courses', fn (User $u) => $u->isAdmin());
        Gate::define('manage-enrollments', fn (User $u) => $u->isAdmin() || $u->isTeacher());
        Gate::define('delete-records', fn (User $u) => $u->isAdmin());
        Gate::define('manage-users', fn (User $u) => $u->isAdmin());
    }
}
