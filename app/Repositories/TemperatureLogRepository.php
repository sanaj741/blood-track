<?php

namespace App\Repositories;

use App\Models\TemperatureLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TemperatureLogRepository
{
    public function create(array $data): TemperatureLog
    {
        return TemperatureLog::create($data);
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = TemperatureLog::query();

        if (isset($filters['refrigerator_id'])) {
            $query->where('refrigerator_id', $filters['refrigerator_id']);
        }

        if (isset($filters['start_date'])) {
            $query->whereDate('recorded_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('recorded_at', '<=', $filters['end_date']);
        }

        $this->applySorting($query, $filters, ['id', 'temperature', 'recorded_at', 'created_at']);

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function paginateForRefrigerator(int $refrigeratorId, array $filters): LengthAwarePaginator
    {
        $query = TemperatureLog::query()->where('refrigerator_id', $refrigeratorId);

        if (isset($filters['start_date'])) {
            $query->whereDate('recorded_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('recorded_at', '<=', $filters['end_date']);
        }

        $this->applySorting($query, $filters, ['id', 'temperature', 'recorded_at', 'created_at']);

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getLatestAnalysisDate(int $refrigeratorId): ?string
    {
        return TemperatureLog::query()
            ->where('refrigerator_id', $refrigeratorId)
            ->selectRaw('DATE(MAX(recorded_at)) as analysis_date')
            ->value('analysis_date');
    }

    public function getDailySummary(int $refrigeratorId, string $analysisDate): object|null
    {
        return TemperatureLog::query()
            ->where('refrigerator_id', $refrigeratorId)
            ->whereDate('recorded_at', $analysisDate)
            ->selectRaw('ROUND(AVG(temperature), 2) as daily_average_temperature')
            ->selectRaw('ROUND(MAX(temperature), 2) as highest_temperature')
            ->selectRaw('ROUND(MIN(temperature), 2) as lowest_temperature')
            ->first();
    }

    public function calculateUnsafeWindow(int $refrigeratorId, string $analysisDate): object
    {
        return DB::query()
            ->fromSub(function ($query) use ($refrigeratorId, $analysisDate) {
                $query->from('temperature_logs')
                    ->where('refrigerator_id', $refrigeratorId)
                    ->whereDate('recorded_at', $analysisDate)
                    ->selectRaw('temperature')
                    ->selectRaw('recorded_at')
                    ->selectRaw('LEAD(recorded_at) OVER (ORDER BY recorded_at) as next_recorded_at');
            }, 'log_windows')
            ->selectRaw('COALESCE(SUM(CASE WHEN next_recorded_at IS NULL THEN 0 WHEN temperature < 2 OR temperature > 6 THEN TIMESTAMPDIFF(MINUTE, recorded_at, next_recorded_at) ELSE 0 END), 0) as unsafe_minutes')
            ->selectRaw('COALESCE(SUM(CASE WHEN next_recorded_at IS NULL THEN 0 ELSE TIMESTAMPDIFF(MINUTE, recorded_at, next_recorded_at) END), 0) as total_minutes')
            ->first();
    }

    private function applySorting(Builder $query, array $filters, array $allowed): void
    {
        $sortBy = $filters['sort_by'] ?? 'recorded_at';
        $sortDirection = strtolower($filters['sort_direction'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        if (! in_array($sortBy, $allowed, true)) {
            $sortBy = 'recorded_at';
        }

        $query->orderBy($sortBy, $sortDirection);
    }
}
