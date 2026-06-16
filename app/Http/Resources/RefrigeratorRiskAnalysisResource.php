<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefrigeratorRiskAnalysisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Service returns an array, so we need to handle it appropriately
        $data = $this->resource;
        
        if (is_array($data)) {
            return [
                'refrigerator_id' => $data['refrigerator_id'],
                'analysis_date' => $data['analysis_date'],
                'daily_average_temperature' => (float) $data['daily_average_temperature'],
                'highest_temperature' => (float) $data['highest_temperature'],
                'lowest_temperature' => (float) $data['lowest_temperature'],
                'unsafe_minutes' => (int) $data['unsafe_minutes'],
                'risk_percentage' => (float) $data['risk_percentage'],
            ];
        }
        
        return [
            'refrigerator_id' => $this->refrigerator_id,
            'analysis_date' => $this->analysis_date,
            'daily_average_temperature' => (float) $this->daily_average_temperature,
            'highest_temperature' => (float) $this->highest_temperature,
            'lowest_temperature' => (float) $this->lowest_temperature,
            'unsafe_minutes' => (int) $this->unsafe_minutes,
            'risk_percentage' => (float) $this->risk_percentage,
        ];
    }
}
