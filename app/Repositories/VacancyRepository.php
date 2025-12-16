<?php

namespace App\Repositories;

use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class VacancyRepository
{
    /**
     * Cari vacancy berdasarkan ID
     */
    public function findById(int $id): ?Vacancy
    {
        return Vacancy::find($id);
    }

    /**
     * Cari vacancy berdasarkan ID dengan relasi company
     */
    public function findByIdWithCompany(int $id): ?Vacancy
    {
        return Vacancy::with('company')->find($id);
    }

    /**
     * Buat vacancy baru
     */
    public function create(array $data): Vacancy
    {
        return Vacancy::create($data);
    }

    /**
     * Update vacancy
     */
    public function update(Vacancy $vacancy, array $data): Vacancy
    {
        $vacancy->update($data);
        return $vacancy->fresh();
    }

    /**
     * Hapus vacancy
     */
    public function delete(Vacancy $vacancy): bool
    {
        return $vacancy->delete();
    }

    /**
     * Get semua vacancies dengan filter dan pagination
     */
    public function getAllWithFilters(array $filters): LengthAwarePaginator
    {
        $query = Vacancy::query()
            ->with('company')
            ->latest()
            ->active(); // Hanya tampilkan yang belum expired

        // Filter search
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Filter job_type
        if (!empty($filters['job_type'])) {
            $query->byJobType($filters['job_type']);
        }

        // Filter location
        if (!empty($filters['location'])) {
            $query->byLocation($filters['location']);
        }

        // Filter is_remote
        if (isset($filters['is_remote']) && $filters['is_remote'] !== '') {
            $query->byRemote((bool) $filters['is_remote']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get semua vacancies dengan pagination
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Vacancy::with('company')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
