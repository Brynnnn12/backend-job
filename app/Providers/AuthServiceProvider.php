<?php

namespace App\Providers;

use App\Models\Doctor;
use App\Models\Company;
use App\Models\Vacancy;
use App\Models\Hospital;
use App\Models\Specialist;
use App\Policies\DoctorPolicy;
use App\Policies\HospitalPolicy;
use App\Models\BookingTransaction;
use App\Models\HospitalSpecialist;
use App\Policies\SpecialistPolicy;
use App\Policies\BookingTransactionPolicy;
use App\Policies\HospitalSpecialistPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Company::class => \App\Policies\CompanyPolicy::class,
        Vacancy::class => \App\Policies\VacancyPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
