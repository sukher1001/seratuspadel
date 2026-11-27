<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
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
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        View::composer('elements.header', function ($view) {
            $isAdmin = Auth::check();

            $view->with([
                'headerNotifications' => $isAdmin ? Notification::latest()->take(6)->get() : collect(),
                'headerUnreadCount' => $isAdmin ? Notification::unread()->count() : 0,
            ]);
        });
    }
}
