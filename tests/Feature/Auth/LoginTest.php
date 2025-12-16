<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::create(['name' => 'recruiter']);
    Role::create(['name' => 'seeker']);
});

test('pengguna dapat login', function () {

    // 1. ARRANGE
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);
    $user->assignRole('seeker');

    $credentials = [
        'email' => 'test@example.com',
        'password' => 'password',
    ];

    // 2. ACT
    $response = $this->postJson('/api/v1/login', $credentials);

    // 3. ASSERT
    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Login berhasil.',
        ])
        ->assertJsonStructure([
            'data' => [
                'name',
                'token',
                'role',
            ],
        ]);
});

test('pengguna gagal login dengan kredensial salah', function () {

    // 1. ARRANGE
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);
    $user->assignRole('seeker');

    $credentials = [
        'email' => 'test@example.com',
        'password' => 'wrong_password',
    ];

    // 2. ACT
    $response = $this->postJson('/api/v1/login', $credentials);

    // 3. ASSERT
    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'message' => 'Validation Failed',
        ])
        ->assertJsonStructure([
            'errors' => ['email'] // Error ditaruh di field email (Best practice security)
        ]);
});

test('pengguna gagal login dengan email yang tidak terdaftar', function () {
    // 1. ARRANGE
    $credentials = [
        'email' => 'nonexistent@example.com',
        'password' => 'password',
    ];

    // 2. ACT
    $response = $this->postJson('/api/v1/login', $credentials);

    // 3. ASSERT
    $response->assertStatus(422)
        ->assertJsonStructure([
            'errors' => ['email']
        ]);
});
test('pengguna gagal login dengan data tidak lengkap', function () {
    // 1. ARRANGE
    $credentials = [
        'email' => '', // Kosongkan email
        'password' => '', // Kosongkan password
    ];

    // 2. ACT
    $response = $this->postJson('/api/v1/login', $credentials);

    // 3. ASSERT
    $response->assertStatus(422)
        ->assertJsonStructure([
            'errors' => ['email', 'password'] // Harus ada error di kedua field
        ]);
});
