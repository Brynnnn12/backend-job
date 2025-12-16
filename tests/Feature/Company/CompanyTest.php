<?php

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    Role::create(['name' => 'recruiter']);
    Role::create(['name' => 'seeker']);
});

test('dapat menampilkan daftar perusahaan', function () {
    User::factory()->create()->assignRole('recruiter');
    Company::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/companies');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'address',
                    'sector',
                    'size',
                    'website',
                    'about',
                    'user' => [
                        'name'
                    ],
                    'created_at',
                ]
            ],
            'meta' => [
                'current_page',
                'per_page',
                'total',
                'last_page',
                'from',
                'to'
            ]
        ]);
});

test('dapat mencari perusahaan', function () {
    Company::factory()->create(['name' => 'Tech Corp']);
    Company::factory()->create(['name' => 'Design Studio']);

    $response = $this->getJson('/api/v1/companies?search=Tech Corp');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('dapat menampilkan detail perusahaan', function () {
    $company = Company::factory()->create();

    $response = $this->getJson("/api/v1/companies/{$company->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'id' => $company->id,
                'name' => $company->name,
            ]
        ]);
});

test('recruiter dapat membuat perusahaan', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');

    $companyData = [
        'name' => 'Test Company',
        'address' => 'Test Address',
        'sector' => 'Technology',
        'size' => '11-50',
        'website' => 'https://test.com',
        'about' => 'Test company description'
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/companies', $companyData);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Perusahaan berhasil dibuat.',
            'data' => [
                'name' => 'Test Company',
                'address' => 'Test Address',
                'sector' => 'Technology',
                'size' => '11-50',
                'website' => 'https://test.com',
                'about' => 'Test company description',
            ]
        ]);

    expect(Company::where('name', 'Test Company')->where('user_id', $user->id)->exists())->toBeTrue();
});

test('dapat membuat perusahaan dengan logo', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');

    $logo = UploadedFile::fake()->image('logo.jpg');

    $companyData = [
        'name' => 'Test Company',
        'address' => 'Test Address',
        'logo' => $logo
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/companies', $companyData);

    $response->assertStatus(201);

    $company = Company::where('user_id', $user->id)->first();
    expect($company->logo)->not->toBeNull();
    Storage::disk('public')->assertExists($company->logo);
});

test('seeker tidak dapat membuat perusahaan', function () {
    $user = User::factory()->create();
    $user->assignRole('seeker');

    $companyData = [
        'name' => 'Test Company',
        'address' => 'Test Address'
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/companies', $companyData);

    $response->assertStatus(403);
});

test('user dapat memperbarui perusahaan sendiri', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');
    $company = Company::factory()->create(['user_id' => $user->id]);

    $updateData = [
        'name' => 'Updated Company Name',
        'address' => 'Updated Address'
    ];

    $response = $this->actingAs($user)
        ->putJson("/api/v1/companies/{$company->id}", $updateData);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Perusahaan berhasil diperbarui.',
            'data' => [
                'name' => 'Updated Company Name',
                'address' => 'Updated Address',
            ]
        ]);
});

test('user tidak dapat memperbarui perusahaan orang lain', function () {
    $user1 = User::factory()->create();
    $user1->assignRole('recruiter');
    $user2 = User::factory()->create();
    $user2->assignRole('recruiter');

    $company = Company::factory()->create(['user_id' => $user2->id]);

    $updateData = ['name' => 'Hacked Company Name'];

    $response = $this->actingAs($user1)
        ->putJson("/api/v1/companies/{$company->id}", $updateData);

    $response->assertStatus(403);
});

test('user dapat menghapus perusahaan sendiri', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');
    $company = Company::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)
        ->deleteJson("/api/v1/companies/{$company->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Perusahaan berhasil dihapus.'
        ]);

    expect(Company::find($company->id))->toBeNull();
});

test('user dapat melihat perusahaan sendiri', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');
    $company = Company::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)
        ->getJson('/api/v1/my-company');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'id' => $company->id,
                'name' => $company->name,
                'address' => $company->address,
                'sector' => $company->sector,
                'size' => $company->size,
                'website' => $company->website,
                'about' => $company->about,
            ]
        ]);
});

test('mengembalikan 404 ketika user tidak memiliki perusahaan', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');

    $response = $this->actingAs($user)
        ->getJson('/api/v1/my-company');

    $response->assertStatus(404)
        ->assertJson([
            'success' => false,
            'message' => 'Perusahaan tidak ditemukan.'
        ]);
});

test('memvalidasi field yang wajib pada pembuatan', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');

    $response = $this->actingAs($user)
        ->postJson('/api/v1/companies', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'address']);
});

test('memvalidasi format URL website', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');

    $companyData = [
        'name' => 'Test Company',
        'address' => 'Test Address',
        'website' => 'invalid-url'
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/companies', $companyData);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['website']);
});

test('memvalidasi tipe file logo', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');

    $invalidFile = UploadedFile::fake()->create('document.pdf', 100);

    $companyData = [
        'name' => 'Test Company',
        'address' => 'Test Address',
        'logo' => $invalidFile
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/companies', $companyData);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['logo']);
});
