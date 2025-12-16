<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CompanyRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CompanyService
{
    public function __construct(protected CompanyRepository $companyRepository) {}

    /**
     * Buat company baru
     */
    public function create(array $data, int $userId): Company
    {
        $data['user_id'] = $userId;

        // Handle file upload untuk logo
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            $data['logo'] = $this->uploadLogo($data['logo']);
        }

        return $this->companyRepository->create($data)->load('user');
    }

    /**
     * Update company
     */
    public function update(Company $company, array $data): Company
    {
        // Handle file upload untuk logo
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            // Hapus logo lama jika ada
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $data['logo'] = $this->uploadLogo($data['logo']);
        }

        return $this->companyRepository->update($company, $data)->load('user');
    }

    /**
     * Hapus company
     */
    public function delete(Company $company): bool
    {
        // Hapus logo dari storage jika ada
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        return $this->companyRepository->delete($company);
    }

    /**
     * Get company berdasarkan ID
     */
    public function findById(int $id): ?Company
    {
        return $this->companyRepository->findByIdWithUser($id);
    }

    /**
     * Get company berdasarkan user ID
     */
    public function findByUserId(int $userId): ?Company
    {
        return $this->companyRepository->findByUserId($userId)?->load('user');
    }

    /**
     * Handle Filter, Search, dan Pagination sekaligus
     */
    public function getAll(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->companyRepository->getAllWithFilters($filters);
    }
    public function getAllPaginated(int $perPage = 15)
    {
        return $this->companyRepository->getAllPaginated($perPage);
    }

    /**
     * Upload logo ke storage
     */
    private function uploadLogo(UploadedFile $file): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('companies/logos', $filename, 'public');
    }
}
