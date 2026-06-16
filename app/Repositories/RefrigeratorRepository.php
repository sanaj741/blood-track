<?php

namespace App\Repositories;

use App\Models\Refrigerator;
use Illuminate\Database\Eloquent\Collection;

class RefrigeratorRepository
{
    public function findOrFail(int $id): Refrigerator
    {
        return Refrigerator::with(['bloodBank', 'bloodBags', 'temperatureLogs'])
            ->withCount(['bloodBags', 'temperatureLogs'])
            ->findOrFail($id);
    }

    public function listHighRiskByBloodBank(int $bloodBankId): Collection
    {
        return Refrigerator::with(['bloodBank', 'bloodBags'])
            ->withCount(['bloodBags', 'temperatureLogs as unsafe_temperature_logs_count' => function ($query) {
                $query->where('temperature', '>', 6);
            }])
            ->where('blood_bank_id', $bloodBankId)
            ->whereHas('temperatureLogs', function ($query) {
                $query->where('temperature', '>', 6);
            })
            ->orderByDesc('unsafe_temperature_logs_count')
            ->get();
    }
}
