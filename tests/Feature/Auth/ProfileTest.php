<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::create(['name' => 'recruiter']);
    Role::create(['name' => 'seeker']);
});

test('pengguna dapat mendapatkan profil', function () {
    // 1. ARRANGE
    $user = User::factory()->create();
    $user->assignRole('seeker');

    // 2. ACT
    $response = $this->actingAs($user, 'sanctum')
        ->getJson('/api/v1/me');

    // 3. ASSERT
    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Data pengguna berhasil diambil.',
        ])
        ->assertJsonStructure([
            'data' => ['id', 'name', 'email'],
        ]);
});

test('pengguna dapat logout', function () {
    // 1. ARRANGE
    $user = User::factory()->create();
    $user->assignRole('seeker');

    $token = $user->createToken('test-token')->plainTextToken;

    // 2. ACT
    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/logout');

    // 3. ASSERT
    $response->assertStatus(204);

    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->id,
    ]);
});

test('pengguna dapat update profile', function () {
    // 1. ARRANGE
    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);
    $user->assignRole('seeker');

    $updateData = [
        'name' => 'New Name',
        'email' => 'new@example.com',
    ];

    // 2. ACT
    $response = $this->actingAs($user, 'sanctum')
        ->putJson('/api/v1/profile', $updateData);

    // 3. ASSERT
    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
        ])
        ->assertJsonStructure([
            'data' => ['id', 'name', 'email'],
        ]);

    // Pastikan data di database terupdate
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'New Name',
        'email' => 'new@example.com',
    ]);
});

test('pengguna dapat ganti password', function () {
    // 1. ARRANGE
    $user = User::factory()->create([
        'password' => bcrypt('oldpassword'),
    ]);
    $user->assignRole('seeker');

    $passwordData = [
        'current_password' => 'oldpassword',
        'password' => 'newpassword',
        'password_confirmation' => 'newpassword',
    ];

    // 2. ACT
    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/change-password', $passwordData);

    // 3. ASSERT
    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Password berhasil diubah.',
        ]);

    // Pastikan password di database terupdate
    $user->refresh();
    expect(\Hash::check('newpassword', $user->password))->toBeTrue();
});

test('pengguna gagal update profile karena email sudah digunakan', function () {
    // 1. ARRANGE
    $user1 = User::factory()->create(['email' => 'user1@example.com']);
    $user1->assignRole('seeker');

    $user2 = User::factory()->create(['email' => 'user2@example.com']);
    $user2->assignRole('seeker');

    $updateData = [
        'name' => 'New Name',
        'email' => 'user2@example.com', // Email yang sudah digunakan user lain
    ];

    // 2. ACT
    $response = $this->actingAs($user1, 'sanctum')
        ->putJson('/api/v1/profile', $updateData);

    // 3. ASSERT
    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'message' => 'Validation Failed',
        ])
        ->assertJsonStructure([
            'errors' => ['email'],
        ]);
});

test('pengguna gagal ganti password karena current password salah', function () {
    // 1. ARRANGE
    $user = User::factory()->create([
        'password' => bcrypt('correctpassword'),
    ]);
    $user->assignRole('seeker');

    $passwordData = [
        'current_password' => 'wrongpassword', // Password lama salah
        'password' => 'newpassword',
        'password_confirmation' => 'newpassword',
    ];

    // 2. ACT
    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/change-password', $passwordData);

    // 3. ASSERT
    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'message' => 'Validation Failed',
        ])
        ->assertJsonStructure([
            'errors' => ['current_password'],
        ]);
});
