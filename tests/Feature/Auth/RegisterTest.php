<?php

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::create(['name' => 'recruiter']);
    Role::create(['name' => 'seeker']);
});

test('pengguna dapat mendaftar', function () {

    // 1. ARRANGE (Persiapan Data)
    $payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'seeker',
    ];

    // 2. ACT (Eksekusi)
    $response = $this->postJson('/api/v1/register', $payload);

    // 3. ASSERT (Verifikasi Hasil)
    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Pengguna berhasil didaftarkan.',
        ])
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'email',
                'role',
                'joined_at',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
    ]);
});

test('pengguna dapat mendaftar sebagai recruiter', function () {
    // 1. ARRANGE (Persiapan Data)
    $payload = [
        'name' => 'Recruiter User',
        'email' => 'recruiter@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'recruiter',
    ];

    // 2. ACT (Eksekusi)
    $response = $this->postJson('/api/v1/register', $payload);

    // 3. ASSERT (Verifikasi Hasil)
    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Pengguna berhasil didaftarkan.',
        ])
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'email',
                'role',
                'joined_at',
            ],
        ]);

    // Pastikan masuk ke database dengan role recruiter
    $this->assertDatabaseHas('users', [
        'email' => 'recruiter@example.com',
    ]);

    $user = User::where('email', 'recruiter@example.com')->first();
    expect($user->hasRole('recruiter'))->toBeTrue();
});

test('pengguna dapat mendaftar tanpa role (default seeker)', function () {
    // 1. ARRANGE (Persiapan Data)
    $payload = [
        'name' => 'Default Seeker',
        'email' => 'default@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        // Tidak ada field 'role'
    ];

    // 2. ACT (Eksekusi)
    $response = $this->postJson('/api/v1/register', $payload);

    // 3. ASSERT (Verifikasi Hasil)
    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Pengguna berhasil didaftarkan.',
        ]);

    // Pastikan masuk ke database dengan role seeker (default)
    $user = User::where('email', 'default@example.com')->first();
    expect($user->hasRole('seeker'))->toBeTrue();
});

//gagal register karena email sudah dipakai
test('pengguna gagal mendaftar karena email sudah dipakai', function () {

    // 1. ARRANGE
    // Buat user awal
    User::factory()->create([
        'email' => 'test@example.com',
    ]);
    $payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'seeker', // Pastikan nama role sesuai setup
    ];
    // 2. ACT
    $response = $this->postJson('/api/v1/register', $payload);

    // 3. ASSERT
    $response->assertStatus(422) // Unprocessable Entity
        ->assertJsonValidationErrors(['email']);
});
//gagal register karena password dan konfirmasi tidak sama
test('pengguna gagal mendaftar karena password dan konfirmasi tidak sama', function () {
    // 1. ARRANGE
    $payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'different_password',
        'role' => 'seeker', // Pastikan nama role sesuai setup
    ];

    // 2. ACT
    $response = $this->postJson('/api/v1/register', $payload);


    // 3. ASSERT
    $response->assertStatus(422) // Unprocessable Entity
        ->assertJsonValidationErrors(['password']);
});

//gagal register karena role tidak valid
test('pengguna gagal mendaftar karena role tidak valid', function () {
    // 1. ARRANGE
    $payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'invalid_role', // Role tidak valid
    ];

    // 2. ACT
    $response = $this->postJson('/api/v1/register', $payload);

    // 3. ASSERT
    $response->assertStatus(422) // Unprocessable Entity
        ->assertJsonValidationErrors(['role']);
});
