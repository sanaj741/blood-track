<?php

namespace App\Services;

use App\Models\Alert;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AlertService
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Alert::with('refrigerator');

        if (isset($filters['is_resolved'])) {
            $query->where('is_resolved', filter_var($filters['is_resolved'], FILTER_VALIDATE_BOOLEAN));
        }

        if (isset($filters['refrigerator_id'])) {
            $query->where('refrigerator_id', $filters['refrigerator_id']);
        }

        $query->orderBy('triggered_at', 'desc');

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function createAlert(int $refrigeratorId, string $type, string $message): Alert
    {
        // Check for existing unresolved alert for this refrigerator to prevent duplicates
        $existingAlert = Alert::where('refrigerator_id', $refrigeratorId)
            ->where('type', $type)
            ->where('is_resolved', false)
            ->first();

        if ($existingAlert) {
            return $existingAlert;
        }

        return Alert::create([
            'refrigerator_id' => $refrigeratorId,
            'type' => $type,
            'message' => $message,
            'triggered_at' => now(),
            'is_resolved' => false,
        ]);
    }

    public function resolveAlert(int $alertId): Alert
    {
        $alert = Alert::findOrFail($alertId);

        $alert->update([
            'is_resolved' => true,
            'resolved_at' => now(),
        ]);

        return $alert->load('refrigerator');
    }

    public function getUnresolved(): LengthAwarePaginator
    {
        return Alert::with('refrigerator')
            ->where('is_resolved', false)
            ->orderBy('triggered_at', 'desc')
            ->paginate(15);
    }
}
