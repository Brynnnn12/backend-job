<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Auth\Access\Response;

class VacancyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Vacancy $vacancy): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): Response
    {
        if (!$user->hasRole('recruiter')) {
            return Response::deny('Hanya akun Recruiter yang dapat membuat lowongan pekerjaan.');
        }

        if (!$user->company) {
            return Response::deny('Anda harus memiliki perusahaan terlebih dahulu untuk membuat lowongan pekerjaan.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Vacancy $vacancy): Response
    {
        // 1. Cek Role
        if (!$user->hasRole('recruiter')) {
            return Response::deny('Hanya akun Recruiter yang dapat melakukan update.');
        }

        // 2. Cek Kepemilikan (Ownership)
        if ($user->id !== $vacancy->company->user_id) {
            return Response::deny('Anda tidak memiliki hak akses untuk mengubah data lowongan pekerjaan ini.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Vacancy $vacancy): Response
    {
        // 1. Cek Role
        if (!$user->hasRole('recruiter')) {
            return Response::deny('Hanya akun Recruiter yang dapat melakukan delete.');
        }

        // 2. Cek Kepemilikan (Ownership)
        if ($user->id !== $vacancy->company->user_id) {
            return Response::deny('Anda tidak memiliki hak akses untuk menghapus data lowongan pekerjaan ini.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Vacancy $vacancy): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Vacancy $vacancy): bool
    {
        return false;
    }
}
