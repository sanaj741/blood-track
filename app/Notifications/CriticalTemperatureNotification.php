<?php

namespace App\Notifications;

use App\Models\Alert;
use App\Models\Refrigerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class CriticalTemperatureNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Alert $alert;
    public Refrigerator $refrigerator;

    public function __construct(Alert $alert, Refrigerator $refrigerator)
    {
        $this->alert = $alert;
        $this->refrigerator = $refrigerator;
    }

    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'alert_id' => $this->alert->id,
            'refrigerator_id' => $this->refrigerator->id,
            'message' => $this->alert->message,
            'triggered_at' => $this->alert->triggered_at?->toDateTimeString(),
        ];
    }

    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'alert_id' => $this->alert->id,
            'refrigerator_id' => $this->refrigerator->id,
            'message' => $this->alert->message,
            'triggered_at' => $this->alert->triggered_at?->toDateTimeString(),
        ]);
    }
}
