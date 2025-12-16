<?php

use App\Models\User;
use App\Models\Company;
use App\Models\Vacancy;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::create(['name' => 'recruiter']);
    Role::create(['name' => 'seeker']);
});

test('dapat menampilkan daftar lowongan', function () {
    Company::factory()->count(2)->create();
    Vacancy::factory()->count(5)->create();

    $response = $this->getJson('/api/v1/vacancies');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'job_type',
                    'location',
                    'is_remote',
                    'location_display',
                    'is_salary_visible',
                    'salary_display',
                    'min_experience',
                    'quota',
                    'description',
                    'expired_at',
                    'posted_at',
                    'company' => [
                        'id',
                        'name',
                        'sector',
                        'logo'
                    ],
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

test('dapat mencari lowongan berdasarkan judul', function () {
    Company::factory()->create();
    Vacancy::factory()->create(['title' => 'Senior Developer']);
    Vacancy::factory()->create(['title' => 'UI Designer']);

    $response = $this->getJson('/api/v1/vacancies?search=Developer');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('dapat memfilter lowongan berdasarkan job_type', function () {
    Company::factory()->create();
    Vacancy::factory()->create(['job_type' => 'Full-time']);
    Vacancy::factory()->create(['job_type' => 'Part-time']);

    $response = $this->getJson('/api/v1/vacancies?job_type=Full-time');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('dapat memfilter lowongan berdasarkan lokasi', function () {
    Company::factory()->create();
    Vacancy::factory()->create(['location' => 'Jakarta']);
    Vacancy::factory()->create(['location' => 'Bandung']);

    $response = $this->getJson('/api/v1/vacancies?location=Jakarta');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('dapat memfilter lowongan remote', function () {
    Company::factory()->create();
    Vacancy::factory()->create(['is_remote' => true]);
    Vacancy::factory()->create(['is_remote' => false]);

    $response = $this->getJson('/api/v1/vacancies?is_remote=1');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('dapat menampilkan detail lowongan', function () {
    $company = Company::factory()->create();
    $vacancy = Vacancy::factory()->create(['company_id' => $company->id]);

    $response = $this->getJson("/api/v1/vacancies/{$vacancy->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'id' => $vacancy->id,
                'title' => $vacancy->title,
                'company' => [
                    'name' => $company->name,
                ]
            ]
        ]);
});

test('recruiter dapat membuat lowongan', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');
    $company = Company::factory()->create(['user_id' => $user->id]);

    $vacancyData = [
        'title' => 'Senior Backend Developer',
        'job_type' => 'Full-time',
        'location' => 'Jakarta',
        'is_remote' => false,
        'salary_min' => 15000000,
        'salary_max' => 25000000,
        'is_salary_visible' => true,
        'min_experience' => '3 tahun',
        'quota' => 2,
        'description' => 'We are looking for a Senior Backend Developer...',
        'expired_at' => now()->addDays(7)->format('Y-m-d')
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/vacancies', $vacancyData);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Lowongan berhasil dibuat.',
            'data' => [
                'title' => 'Senior Backend Developer',
                'job_type' => 'Full-time',
                'location' => 'Jakarta',
            ]
        ]);

    expect(Vacancy::where('title', 'Senior Backend Developer')->where('company_id', $company->id)->exists())->toBeTrue();
});

test('seeker tidak dapat membuat lowongan', function () {
    $user = User::factory()->create();
    $user->assignRole('seeker');

    $vacancyData = [
        'title' => 'Test Vacancy',
        'job_type' => 'full-time',
        'location' => 'Jakarta'
    ];

    $response = $this->actingAs($user)
        ->postJson('/api/v1/vacancies', $vacancyData);

    $response->assertStatus(403);
});

test('recruiter dapat memperbarui lowongan sendiri', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');
    $company = Company::factory()->create(['user_id' => $user->id]);
    $vacancy = Vacancy::factory()->create(['company_id' => $company->id]);

    $updateData = [
        'title' => 'Updated Job Title',
        'location' => 'Bandung'
    ];

    $response = $this->actingAs($user)
        ->putJson("/api/v1/vacancies/{$vacancy->id}", $updateData);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Lowongan berhasil diperbarui.',
            'data' => [
                'title' => 'Updated Job Title',
                'location' => 'Bandung',
            ]
        ]);
});

test('recruiter tidak dapat memperbarui lowongan orang lain', function () {
    $user1 = User::factory()->create();
    $user1->assignRole('recruiter');
    $user2 = User::factory()->create();
    $user2->assignRole('recruiter');

    $company2 = Company::factory()->create(['user_id' => $user2->id]);
    $vacancy = Vacancy::factory()->create(['company_id' => $company2->id]);

    $updateData = ['title' => 'Hacked Job Title'];

    $response = $this->actingAs($user1)
        ->putJson("/api/v1/vacancies/{$vacancy->id}", $updateData);

    $response->assertStatus(403);
});

test('recruiter dapat menghapus lowongan sendiri', function () {
    $user = User::factory()->create();
    $user->assignRole('recruiter');
    $company = Company::factory()->create(['user_id' => $user->id]);
    $vacancy = Vacancy::factory()->create(['company_id' => $company->id]);

    $response = $this->actingAs($user)
        ->deleteJson("/api/v1/vacancies/{$vacancy->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Lowongan berhasil dihapus.'
        ]);

    expect(Vacancy::find($vacancy->id))->toBeNull();
});

test('recruiter tidak dapat menghapus lowongan orang lain', function () {
    $user1 = User::factory()->create();
    $user1->assignRole('recruiter');
    $user2 = User::factory()->create();
    $user2->assignRole('recruiter');

    $company2 = Company::factory()->create(['user_id' => $user2->id]);
    $vacancy = Vacancy::factory()->create(['company_id' => $company2->id]);

    $response = $this->actingAs($user1)
        ->deleteJson("/api/v1/vacancies/{$vacancy->id}");

    $response->assertStatus(403);
});
