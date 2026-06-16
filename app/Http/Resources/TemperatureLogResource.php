<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TemperatureLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'refrigerator_id' => $this->refrigerator_id,
            'temperature' => (float) $this->temperature,
            'recorded_at' => $this->recorded_at?->toISOString(),
            'refrigerator' => $this->whenLoaded('refrigerator', fn (): array => [
                'id' => $this->refrigerator->id,
                'name' => $this->refrigerator->name,
                'location' => $this->refrigerator->location,
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
