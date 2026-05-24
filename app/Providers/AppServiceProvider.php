<?php

namespace App\Providers;

use App\Models\Property;
use App\Models\Lead;
use App\Models\Task;
use App\Observers\PropertyObserver;
use App\Policies\PropertyPolicy;
use App\Policies\LeadPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Register Observer
        Property::observe(PropertyObserver::class);

        // Register Policies
        Gate::policy(Property::class, PropertyPolicy::class);
        Gate::policy(Lead::class, LeadPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);

        // Custom Rate Limiters
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->input('email') . '|' . $request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('mortgage', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('leads', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
