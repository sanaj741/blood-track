<?php

namespace App\Services;

use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use Illuminate\Support\Facades\DB;

class RefrigeratorRiskAnalysisService
{
    public function analyze(int $refrigeratorId): array
    {
        Refrigerator::findOrFail($refrigeratorId);

        $analysisDate = TemperatureLog::query()
            ->where('refrigerator_id', $refrigeratorId)
            ->selectRaw('DATE(MAX(recorded_at)) as analysis_date')
            ->value('analysis_date');

        if (! $analysisDate) {
            return [
                'refrigerator_id' => $refrigeratorId,
                'analysis_date' => null,
                'daily_average_temperature' => 0.0,
                'highest_temperature' => 0.0,
                'lowest_temperature' => 0.0,
                'unsafe_minutes' => 0,
                'risk_percentage' => 0.0,
            ];
        }

        $summary = TemperatureLog::query()
            ->where('refrigerator_id', $refrigeratorId)
            ->whereDate('recorded_at', $analysisDate)
            ->selectRaw('ROUND(AVG(temperature), 2) as daily_average_temperature')
            ->selectRaw('ROUND(MAX(temperature), 2) as highest_temperature')
            ->selectRaw('ROUND(MIN(temperature), 2) as lowest_temperature')
            ->first();

        $minutesDiffExpression = $this->minutesDiffExpression('recorded_at', 'next_recorded_at');

        $unsafeWindow = DB::query()
            ->fromSub(function ($query) use ($refrigeratorId, $analysisDate) {
                $query->from('temperature_logs')
                    ->where('refrigerator_id', $refrigeratorId)
                    ->whereDate('recorded_at', $analysisDate)
                    ->selectRaw('temperature')
                    ->selectRaw('recorded_at')
                    ->selectRaw('LEAD(recorded_at) OVER (ORDER BY recorded_at) as next_recorded_at');
            }, 'log_windows')
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN next_recorded_at IS NULL THEN 0
                        WHEN temperature < 2 OR temperature > 6
                            THEN {$minutesDiffExpression}
                        ELSE 0
                    END
                ), 0) as unsafe_minutes
            ")
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN next_recorded_at IS NULL THEN 0
                        ELSE {$minutesDiffExpression}
                    END
                ), 0) as total_minutes
            ")
            ->first();

        $unsafeMinutes = (int) ($unsafeWindow->unsafe_minutes ?? 0);
        $totalMinutes = (int) ($unsafeWindow->total_minutes ?? 0);
        $riskPercentage = $totalMinutes > 0
            ? round(($unsafeMinutes / $totalMinutes) * 100, 2)
            : 0.0;

        return [
            'refrigerator_id' => $refrigeratorId,
            'analysis_date' => $analysisDate,
            'daily_average_temperature' => (float) ($summary?->daily_average_temperature ?? 0),
            'highest_temperature' => (float) ($summary?->highest_temperature ?? 0),
            'lowest_temperature' => (float) ($summary?->lowest_temperature ?? 0),
            'unsafe_minutes' => $unsafeMinutes,
            'risk_percentage' => $riskPercentage,
        ];
    }

    private function minutesDiffExpression(string $startColumn, string $endColumn): string
    {
        return match (DB::getDriverName()) {
            'sqlite' => "CAST(((julianday({$endColumn}) - julianday({$startColumn})) * 24 * 60) AS INTEGER)",
            default => "TIMESTAMPDIFF(MINUTE, {$startColumn}, {$endColumn})",
        };
    }
}
