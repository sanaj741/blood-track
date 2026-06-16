<?php

namespace App\Services;

use App\Models\BloodBag;
use App\Repositories\BloodBagRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BloodBagService
{
    public function __construct(
        private readonly BloodBagRepository $bloodBagRepository
    ) {
    }

    public function list(array $filters): LengthAwarePaginator
    {
        return $this->bloodBagRepository->paginate($filters);
    }

    public function getById(int $id): BloodBag
    {
        return $this->bloodBagRepository->findOrFail($id);
    }

    public function create(array $data): BloodBag
    {
        return $this->bloodBagRepository->create($data);
    }

    public function update(int $id, array $data): BloodBag
    {
        $bloodBag = $this->bloodBagRepository->findOrFail($id);

        return $this->bloodBagRepository->update($bloodBag, $data);
    }

    public function delete(int $id): void
    {
        $bloodBag = $this->bloodBagRepository->findOrFail($id);

        $this->bloodBagRepository->delete($bloodBag);
    }
}
