<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BloodBagResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'refrigerator_id' => $this->refrigerator_id,
            'bag_number' => $this->bag_number,
            'blood_group' => $this->blood_group,
            'donor_name' => $this->donor_name,
            'collection_date' => $this->collection_date?->toDateString(),
            'expiry_date' => $this->expiry_date?->toDateString(),
            'quantity_ml' => $this->quantity_ml,
            'status' => $this->status?->value ?? $this->status,
            'status_label' => $this->status_label,
            'is_expired' => $this->is_expired,
            'refrigerator' => $this->whenLoaded('refrigerator', fn (): array => [
                'id' => $this->refrigerator->id,
                'name' => $this->refrigerator->name,
                'location' => $this->refrigerator->location,
                'blood_bank' => $this->whenLoaded('refrigerator.bloodBank', fn (): array => [
                    'id' => $this->refrigerator->bloodBank->id,
                    'name' => $this->refrigerator->bloodBank->name,
                ]),
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
