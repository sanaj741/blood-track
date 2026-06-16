<?php

namespace App\Services;

use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TemperatureService
{
    public function createLog(int $refrigeratorId, array $data): TemperatureLog
    {
        $data['refrigerator_id'] = $refrigeratorId;

        if (empty($data['recorded_at'])) {
            $data['recorded_at'] = now();
        }

        $log = TemperatureLog::create($data);

        return $log->load('refrigerator');
    }

    public function getLogsForRefrigerator(int $refrigeratorId, array $filters = []): LengthAwarePaginator
    {
        Refrigerator::findOrFail($refrigeratorId);

        $query = TemperatureLog::where('refrigerator_id', $refrigeratorId)
            ->with('refrigerator')
            ->orderBy('recorded_at', 'desc');

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function analyzeRefrigerator(int $refrigeratorId, string $date): array
    {
        Refrigerator::findOrFail($refrigeratorId);

        $result = TemperatureLog::where('refrigerator_id', $refrigeratorId)
            ->whereDate('recorded_at', $date)
            ->selectRaw('ROUND(AVG(temperature), 2) as daily_average_temperature')
            ->selectRaw('ROUND(MAX(temperature), 2) as highest_temperature')
            ->selectRaw('ROUND(MIN(temperature), 2) as lowest_temperature')
            ->selectRaw('COUNT(*) as total_minutes')
            ->selectRaw("SUM(CASE WHEN status != 'safe' THEN 1 ELSE 0 END) as unsafe_minutes")
            ->first();

        $totalMinutes = (int) ($result->total_minutes ?? 0);

        if ($totalMinutes === 0) {
            return [
                'refrigerator_id' => $refrigeratorId,
                'date' => $date,
                'daily_average_temperature' => 0.0,
                'highest_temperature' => 0.0,
                'lowest_temperature' => 0.0,
                'total_minutes' => 0,
                'unsafe_minutes' => 0,
                'risk_percentage' => 0.0,
                'health_score' => 100.0,
                'message' => 'No temperature logs found for this date.',
            ];
        }

        $unsafeMinutes = (int) ($result->unsafe_minutes ?? 0);
        $riskPercentage = round(($unsafeMinutes / $totalMinutes) * 100, 2);
        $healthScore = round(100 - $riskPercentage, 2);

        return [
            'refrigerator_id' => $refrigeratorId,
            'date' => $date,
            'daily_average_temperature' => (float) ($result->daily_average_temperature ?? 0),
            'highest_temperature' => (float) ($result->highest_temperature ?? 0),
            'lowest_temperature' => (float) ($result->lowest_temperature ?? 0),
            'total_minutes' => $totalMinutes,
            'unsafe_minutes' => $unsafeMinutes,
            'risk_percentage' => $riskPercentage,
            'health_score' => $healthScore,
        ];
    }
}
