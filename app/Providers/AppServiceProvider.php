<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Event;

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
        View::composer('layouts.admin', function ($view) {
            $sidebarEvents = Event::active()->select('id', 'title', 'category', 'status', 'event_date')
                ->withCount('registrations')
                ->orderBy('event_date', 'asc')
                ->get();
            $view->with('sidebarEvents', $sidebarEvents);
        });
    }
}
