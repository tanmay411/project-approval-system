<?php

namespace App\Providers;

use App\Models\Project;
use App\Policies\ProjectPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void {}

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        // Register Policy
        Gate::policy(Project::class, ProjectPolicy::class);

        // Additional Gates
        Gate::define('bulk-action', fn ($user) => $user->isAdmin());
        Gate::define('admin-access', fn ($user) => $user->isAdmin());
    }
}
