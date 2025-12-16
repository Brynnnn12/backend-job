<?php

namespace App\Repositories;

use App\Models\User;

class AuthRepository
{
    /**
     * Cari user berdasarkan email
     */
    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    /**
     * Buat user baru
     */
    public function create(array $data)
    {
        return User::create($data);
    }

    /**
     * Cari user berdasarkan ID
     */
    public function findById(int $id)
    {
        return User::find($id);
    }

    /**
     * Update user
     */
    public function update(User $user, array $data)
    {
        $user->update($data);
        return $user->fresh();
    }
}
