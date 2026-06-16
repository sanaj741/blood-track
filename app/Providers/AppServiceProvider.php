<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\TemperatureLog;
use App\Observers\TemperatureLogObserver;
use Illuminate\Support\Facades\Event;
use App\Events\CriticalTemperatureDetected;
use App\Listeners\QueueProcessCriticalAlert;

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
        Schema::defaultStringLength(191);

        // Register TemperatureLog observer
        TemperatureLog::observe(TemperatureLogObserver::class);

        // Map event to listener (avoid separate EventServiceProvider)
        Event::listen(CriticalTemperatureDetected::class, [QueueProcessCriticalAlert::class, 'handle']);
    }
}
