<?php

namespace App\Observers;

use App\Events\CriticalTemperatureDetected;
use App\Jobs\ProcessCriticalAlertJob;
use App\Models\TemperatureLog;
use Illuminate\Support\Facades\DB;

class TemperatureLogObserver
{
    public function created(TemperatureLog $log): void
    {
        $end = $log->recorded_at;
        $start = $end->copy()->subMinutes(30);

        $unsafeWindow = DB::query()
            ->fromSub(function ($query) use ($log, $start, $end) {
                $query->from('temperature_logs')
                    ->where('refrigerator_id', $log->refrigerator_id)
                    ->whereBetween('recorded_at', [$start->toDateTimeString(), $end->toDateTimeString()])
                    ->selectRaw('temperature')
                    ->selectRaw('recorded_at')
                    ->selectRaw('LEAD(recorded_at) OVER (ORDER BY recorded_at) as next_recorded_at');
            }, 'log_windows')
            ->selectRaw('COALESCE(SUM(CASE WHEN next_recorded_at IS NULL THEN 0 WHEN temperature > 8 THEN TIMESTAMPDIFF(MINUTE, recorded_at, next_recorded_at) ELSE 0 END), 0) as unsafe_minutes')
            ->selectRaw('COALESCE(SUM(CASE WHEN next_recorded_at IS NULL THEN 0 ELSE TIMESTAMPDIFF(MINUTE, recorded_at, next_recorded_at) END), 0) as total_minutes')
            ->first();

        $unsafeMinutes = (int) ($unsafeWindow->unsafe_minutes ?? 0);

        // if unsafe continuous minutes >= 10, dispatch event and queue processing
        if ($unsafeMinutes >= 10) {
            $triggeredAt = $end; 

            // broadcast event for real-time listeners (listeners will queue processing)
            event(new CriticalTemperatureDetected($log->refrigerator_id, $triggeredAt, $unsafeMinutes));
        }
    }
}
