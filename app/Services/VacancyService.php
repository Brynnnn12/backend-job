<?php

namespace App\Services;

use App\Models\Vacancy;
use App\Repositories\VacancyRepository;

class VacancyService
{
    public function __construct(protected VacancyRepository $vacancyRepository) {}

    /**
     * Buat vacancy baru
     */
    public function create(array $data): Vacancy
    {
        return $this->vacancyRepository->create($data)->load('company');
    }

    /**
     * Update vacancy
     */
    public function update(Vacancy $vacancy, array $data): Vacancy
    {
        return $this->vacancyRepository->update($vacancy, $data)->load('company');
    }

    /**
     * Hapus vacancy
     */
    public function delete(Vacancy $vacancy): bool
    {
        return $this->vacancyRepository->delete($vacancy);
    }

    /**
     * Get vacancy berdasarkan ID
     */
    public function findById(int $id): ?Vacancy
    {
        return $this->vacancyRepository->findByIdWithCompany($id);
    }

    /**
     * Get semua vacancies dengan pagination
     */
    public function getAll(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->vacancyRepository->getAllWithFilters($filters);
    }
}
