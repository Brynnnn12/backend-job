<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{

    public function __construct(protected AuthRepository $authRepository) {}

    /**
     * Register user baru
     */
    public function register(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['password'] = Hash::make($data['password']);

            $user = $this->authRepository->create($data);

            $user->assignRole($data['role'] ?? 'seeker');

            return $user;
        });
    }

    /**
     * Login user
     */
    public function login(array $credentials)
    {
        $user = $this->authRepository->findByEmail($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial yang diberikan salah.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        $role = $user->getRoleNames()->first();

        return [
            'name' => $user->name,
            'token' => $token,
            'role' => $role
        ];
    }

    public function logout(User $user)
    {
        /** @var \Laravel\Sanctum\PersonalAccessToken $token */
        $token = $user->currentAccessToken();


        if ($token) {
            $token->delete();
        }
    }

    /**
     * Update profile user
     */
    public function updateProfile(User $user, array $data)
    {
        return $this->authRepository->update($user, $data);
    }

    /**
     * Change password user
     */
    public function changePassword(User $user, array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return $this->authRepository->update($user, $data);
    }
}
