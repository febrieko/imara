<?php

namespace App\Providers;

use App\Services\RoleNotificationService;
use Illuminate\Support\Facades\URL;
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
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.takmir', function ($view) {
            $notif = app(RoleNotificationService::class)->forUser(auth()->user());
            $view->with('roleNotifications', $notif['items'])
                ->with('notifUnreadCount', $notif['unread_count']);
        });
    }
}
