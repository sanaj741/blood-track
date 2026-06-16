<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\BloodBag;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getDashboardData(): array
    {
        $totalBloodBags = BloodBag::count();

        $availableByBloodGroup = BloodBag::where('status', 'available')
            ->select('blood_group')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('SUM(quantity_ml) as total_ml')
            ->groupBy('blood_group')
            ->get()
            ->map(fn ($item) => [
                'blood_group' => $item->blood_group,
                'count' => (int) $item->count,
                'total_ml' => (int) $item->total_ml,
            ])
            ->values()
            ->toArray();

        $totalExpiredBags = BloodBag::whereDate('expiry_date', '<', now()->toDateString())
            ->where('status', '!=', 'dispatched')
            ->count();

        $expiringWithin24h = BloodBag::where('status', 'available')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addHours(24)->toDateString())
            ->count();

        $activeRefrigerators = Refrigerator::whereHas('temperatureLogs', function ($query) {
                $query->where('recorded_at', '>=', now()->subDay()->toDateTimeString());
            })
            ->count();

        $criticalAlertsCount = Alert::where('is_resolved', false)
            ->where('type', 'critical_temperature')
            ->count();

        $averageTemperatureToday = TemperatureLog::whereDate('recorded_at', now()->toDateString())
            ->avg('temperature');

        $refrigeratorHealthScores = Refrigerator::select('id', 'name')
            ->get()
            ->map(function ($refrigerator) {
                $totalLogs = TemperatureLog::where('refrigerator_id', $refrigerator->id)
                    ->whereDate('recorded_at', now()->toDateString())
                    ->count();

                $unsafeLogs = TemperatureLog::where('refrigerator_id', $refrigerator->id)
                    ->whereDate('recorded_at', now()->toDateString())
                    ->where(function ($query) {
                        $query->where('temperature', '<', 2)
                            ->orWhere('temperature', '>', 6);
                    })
                    ->count();

                $riskPercentage = $totalLogs > 0 ? ($unsafeLogs / $totalLogs) * 100 : 0;
                $healthScore = round(100 - $riskPercentage, 2);

                return [
                    'id' => $refrigerator->id,
                    'name' => $refrigerator->name,
                    'health_score' => $healthScore,
                ];
            })
            ->toArray();

        return [
            'total_blood_bags' => $totalBloodBags,
            'available_by_blood_group' => $availableByBloodGroup,
            'total_expired_bags' => $totalExpiredBags,
            'expiring_within_24h' => $expiringWithin24h,
            'active_refrigerators' => $activeRefrigerators,
            'critical_alerts_count' => $criticalAlertsCount,
            'average_temperature_today' => $averageTemperatureToday !== null ? round((float) $averageTemperatureToday, 2) : null,
            'refrigerator_health_scores' => $refrigeratorHealthScores,
        ];
    }
}
