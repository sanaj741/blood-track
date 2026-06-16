<?php

namespace App\Services;

use App\Models\TemperatureLog;
use App\Repositories\TemperatureLogRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TemperatureLogService
{
    public function __construct(
        private readonly TemperatureLogRepository $temperatureLogRepository
    ) {
    }

    public function create(array $data): TemperatureLog
    {
        return $this->temperatureLogRepository->create($data);
    }

    public function list(array $filters): LengthAwarePaginator
    {
        return $this->temperatureLogRepository->paginate($filters);
    }

    public function refrigeratorHistory(int $refrigeratorId, array $filters): LengthAwarePaginator
    {
        return $this->temperatureLogRepository->paginateForRefrigerator($refrigeratorId, $filters);
    }
}
