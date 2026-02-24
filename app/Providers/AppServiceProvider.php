<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\UserNotification;
use App\Observers\UserNotificationObserver;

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
        // Register UserNotification observer to send emails
        UserNotification::observe(UserNotificationObserver::class);

        // Share unread notifications with all views for logged-in users
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $unread = UserNotification::where('user_id', Auth::id())->where('is_read', false)->orderBy('created_at', 'desc')->get();
                $view->with('unreadNotifications', $unread);
            }
        });
    }
}
