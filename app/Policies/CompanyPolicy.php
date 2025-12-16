<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CompanyPolicy
{
    /**
     * Tetap bool karena public access (tidak butuh error message)
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Company $company): bool
    {
        return true;
    }

    /**
     * Create: Sudah Mantap (Response)
     */
    public function create(User $user): Response
    {
        if (!$user->hasRole('recruiter')) {
            return Response::deny('Hanya akun Recruiter yang dapat membuat perusahaan.');
        }

        if ($user->company) {
            return Response::deny('Anda sudah memiliki perusahaan. Satu akun hanya boleh mengelola satu perusahaan.');
        }

        return Response::allow();
    }

    /**
     * Update: Ubah jadi Response biar pesan error jelas
     */
    public function update(User $user, Company $company): Response // <--- Ubah tipe return
    {
        // 1. Cek Role
        if (!$user->hasRole('recruiter')) {
            return Response::deny('Hanya akun Recruiter yang dapat melakukan update.');
        }

        // 2. Cek Kepemilikan (Ownership)
        if ($user->id !== $company->user_id) {
            return Response::deny('Anda tidak memiliki hak akses untuk mengubah data perusahaan ini.');
        }

        return Response::allow();
    }

    /**
     * Delete: Ubah jadi Response biar pesan error jelas
     */
    public function delete(User $user, Company $company): Response
    {
        if (!$user->hasRole('recruiter')) {
            return Response::deny('Hanya akun Recruiter yang dapat menghapus perusahaan.');
        }

        if ($user->id !== $company->user_id) {
            return Response::deny('Anda tidak berhak menghapus perusahaan milik orang lain.');
        }

        return Response::allow();
    }

    // Restore & ForceDelete jarang dipakai di API biasa, bool tidak masalah
    public function restore(User $user, Company $company): bool
    {
        return false;
    }

    public function forceDelete(User $user, Company $company): bool
    {
        return false;
    }
}
