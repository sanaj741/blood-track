<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CriticalTemperatureDetected implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $refrigeratorId;
    public \DateTimeInterface $triggeredAt;
    public int $unsafeMinutes;

    public function __construct(int $refrigeratorId, \DateTimeInterface $triggeredAt, int $unsafeMinutes)
    {
        $this->refrigeratorId = $refrigeratorId;
        $this->triggeredAt = $triggeredAt;
        $this->unsafeMinutes = $unsafeMinutes;
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('refrigerator.' . $this->refrigeratorId);
    }

    public function broadcastWith(): array
    {
        return [
            'refrigerator_id' => $this->refrigeratorId,
            'triggered_at' => $this->triggeredAt->format('c'),
            'unsafe_minutes' => $this->unsafeMinutes,
        ];
    }
}
