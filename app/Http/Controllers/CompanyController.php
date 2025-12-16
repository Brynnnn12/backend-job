<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Services\CompanyService;
use App\Helpers\ApiResponse;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function __construct(protected CompanyService $companyService)
    {
        $this->authorizeResource(Company::class, 'company', ['except' => ['index', 'show']]);
    }

    public function index(Request $request): JsonResponse
    {
        $companies = $this->companyService->getAll($request->all());

        return ApiResponse::success(
            CompanyResource::collection($companies),
            'Daftar perusahaan berhasil diambil.'
        );
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $company = $this->companyService->create($request->validated(), $request->user()->id);

        return ApiResponse::success(new CompanyResource($company), 'Perusahaan berhasil dibuat.', 201);
    }

    public function show(Company $company): JsonResponse
    {
        $company = $this->companyService->findById($company->id);

        return ApiResponse::success(new CompanyResource($company), 'Detail perusahaan berhasil diambil.');
    }

    public function update(UpdateCompanyRequest $request, Company $company): JsonResponse
    {
        $company = $this->companyService->update($company, $request->validated());

        return ApiResponse::success(new CompanyResource($company), 'Perusahaan berhasil diperbarui.');
    }

    public function destroy(Company $company): JsonResponse
    {
        $this->companyService->delete($company);

        return ApiResponse::success(null, 'Perusahaan berhasil dihapus.');
    }

    public function myCompany(Request $request): JsonResponse
    {
        // Custom route tidak di-cover authorizeResource, tapi aman karena query by ID user sendiri
        $company = $this->companyService->findByUserId($request->user()->id);

        if (!$company) {
            return ApiResponse::error('Perusahaan tidak ditemukan.', 404);
        }

        return ApiResponse::success(new CompanyResource($company), 'Perusahaan Anda berhasil diambil.');
    }
}
