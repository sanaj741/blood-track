<?php

namespace App\Repositories;

use App\Models\BloodBag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BloodBagRepository
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = BloodBag::select([
                'id',
                'refrigerator_id',
                'bag_number',
                'blood_group',
                'donor_name',
                'collection_date',
                'expiry_date',
                'quantity_ml',
                'status',
            ])
            ->with(['refrigerator.bloodBank']);

        if (isset($filters['search'])) {
            $query->where('bag_number', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['blood_group'])) {
            $query->where('blood_group', strtoupper($filters['blood_group']));
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['blood_bank_id'])) {
            $query->whereHas('refrigerator', function ($subQuery) use ($filters) {
                $subQuery->where('blood_bank_id', $filters['blood_bank_id']);
            });
        }

        if (! empty($filters['has_hot_logs'])) {
            $query->whereHas('refrigerator.temperatureLogs', function ($subQuery) {
                $subQuery->where('temperature', '>', 6);
            });
        }

        $this->applySorting($query, $filters, [
            'id',
            'bag_number',
            'blood_group',
            'donor_name',
            'collection_date',
            'expiry_date',
            'quantity_ml',
            'status',
            'created_at',
        ]);

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function findOrFail(int $id): BloodBag
    {
        return BloodBag::with('refrigerator.bloodBank')->findOrFail($id);
    }

    public function create(array $data): BloodBag
    {
        $bloodBag = BloodBag::create($data);

        return $bloodBag->load('refrigerator.bloodBank');
    }

    public function update(BloodBag $bloodBag, array $data): BloodBag
    {
        $bloodBag->update($data);

        return $bloodBag->load('refrigerator.bloodBank');
    }

    public function delete(BloodBag $bloodBag): void
    {
        $bloodBag->delete();
    }

    private function applySorting(Builder $query, array $filters, array $allowed): void
    {
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = strtolower($filters['sort_direction'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        if (! in_array($sortBy, $allowed, true)) {
            $sortBy = 'created_at';
        }

        $query->orderBy($sortBy, $sortDirection);
    }
}
