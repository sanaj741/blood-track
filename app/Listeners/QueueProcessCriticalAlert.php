<?php

namespace App\Listeners;

use App\Events\CriticalTemperatureDetected;
use App\Jobs\ProcessCriticalAlertJob;

class QueueProcessCriticalAlert
{
    public function handle(CriticalTemperatureDetected $event): void
    {
        ProcessCriticalAlertJob::dispatch($event->refrigeratorId, $event->triggeredAt, $event->unsafeMinutes);
    }
}
