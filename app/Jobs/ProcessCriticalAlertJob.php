<?php

namespace App\Jobs;

use App\Models\Alert;
use App\Models\Refrigerator;
use App\Notifications\CriticalTemperatureNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class ProcessCriticalAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $refrigeratorId;
    public \DateTimeInterface $triggeredAt;
    public int $unsafeMinutes;

    public function __construct(int $refrigeratorId, \DateTimeInterface $triggeredAt, int $unsafeMinutes)
    {
        $this->refrigeratorId = $refrigeratorId;
        $this->triggeredAt = $triggeredAt;
        $this->unsafeMinutes = $unsafeMinutes;
    }

    public function handle(): void
    {
        $refrigerator = Refrigerator::find($this->refrigeratorId);

        if (! $refrigerator) {
            return;
        }

        $message = sprintf('Refrigerator %s exceeded 8°C for %d minutes.', $refrigerator->name ?? $refrigerator->id, $this->unsafeMinutes);

        $alert = Alert::create([
            'refrigerator_id' => $this->refrigeratorId,
            'type' => 'critical_temperature',
            'message' => $message,
            'triggered_at' => $this->triggeredAt,
            'is_resolved' => false,
        ]);

        // Notify all users of the blood bank owning this refrigerator
        $users = $refrigerator->bloodBank?->users ?? collect();

        if ($users->isNotEmpty()) {
            NotificationFacade::send($users, new CriticalTemperatureNotification($alert, $refrigerator));
        }
    }
}
