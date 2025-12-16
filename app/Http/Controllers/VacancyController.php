<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Http\Requests\StoreVacancyRequest;
use App\Http\Requests\UpdateVacancyRequest;
use App\Services\VacancyService;
use App\Helpers\ApiResponse;
use App\Http\Resources\VacancyResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VacancyController extends Controller
{
    public function __construct(protected VacancyService $vacancyService)
    {

        $this->authorizeResource(Vacancy::class, 'vacancy', ['except' => ['index', 'show']]);
    }

    public function index(Request $request): JsonResponse
    {
        $vacancies = $this->vacancyService->getAll($request->all());

        return ApiResponse::success(
            VacancyResource::collection($vacancies),
            'Daftar lowongan berhasil diambil.'
        );
    }

    public function store(StoreVacancyRequest $request): JsonResponse
    {

        $data = $request->validated();
        $data['company_id'] = $request->user()->company->id;

        $vacancy = $this->vacancyService->create($data);

        return ApiResponse::success(new VacancyResource($vacancy), 'Lowongan berhasil dibuat.', 201);
    }

    public function show(Vacancy $vacancy): JsonResponse
    {
        $vacancyDetail = $this->vacancyService->findById($vacancy->id);

        return ApiResponse::success(new VacancyResource($vacancyDetail), 'Detail lowongan berhasil diambil.');
    }

    public function update(UpdateVacancyRequest $request, Vacancy $vacancy): JsonResponse
    {

        $updatedVacancy = $this->vacancyService->update($vacancy, $request->validated());

        return ApiResponse::success(new VacancyResource($updatedVacancy), 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Vacancy $vacancy): JsonResponse
    {

        $this->vacancyService->delete($vacancy);

        return ApiResponse::success(null, 'Lowongan berhasil dihapus.');
    }
}
