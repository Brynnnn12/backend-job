<?php

namespace App\Repositories;

use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyRepository
{
    /**
     * Cari company berdasarkan ID
     */
    public function findById(int $id): ?Company
    {
        return Company::find($id);
    }

    /**
     * Cari company berdasarkan ID dengan relasi user
     */
    public function findByIdWithUser(int $id): ?Company
    {
        return Company::with('user')->find($id);
    }

    /**
     * Buat company baru
     */
    public function create(array $data): Company
    {
        return Company::create($data);
    }

    /**
     * Update company
     */
    public function update(Company $company, array $data): Company
    {
        $company->update($data);
        return $company->fresh();
    }

    /**
     * Hapus company
     */
    public function delete(Company $company): bool
    {
        return $company->delete();
    }

    /**
     * Cari company berdasarkan user ID
     */
    public function findByUserId(int $userId): ?Company
    {
        return Company::where('user_id', $userId)->first();
    }

    /**
     * Get semua companies dengan pagination
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Company::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get semua companies dengan filter dan pagination
     */
    public function getAllWithFilters(array $filters): LengthAwarePaginator
    {
        $query = Company::query()
            ->with('user')
            ->latest();

        // Filter search (mencari di name atau sector)
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Filter sector
        if (!empty($filters['sector'])) {
            $query->where('sector', $filters['sector']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }
}
