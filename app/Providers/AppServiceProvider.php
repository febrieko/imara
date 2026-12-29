<?php

namespace App\Providers;

use App\Services\PrayerTimeService;
use App\Services\RoleNotificationService;
use App\Support\CurrentMasjid;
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
            $masjid = auth()->check() ? CurrentMasjid::get() : null;
            $prayerSummary = app(PrayerTimeService::class)->forMasjid($masjid);
            $view->with('roleNotifications', $notif['items'])
                ->with('notifUnreadCount', $notif['unread_count'])
                ->with('prayerSummary', $prayerSummary);
        });
    }
}
