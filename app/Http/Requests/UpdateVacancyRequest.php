<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVacancyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $companyId = $this->user()->company->id;
        $currentVacancy = $this->route('vacancy');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'not_regex:/<script/i',
                Rule::unique('vacancies')->where(function ($query) use ($companyId) {
                    return $query
                        ->where('company_id', $companyId)
                        ->where('job_type', $this->job_type)
                        ->where('location', $this->location)
                        ->where('expired_at', '>', now());
                })->ignore($currentVacancy->id),
            ],
            'job_type' => ['sometimes', 'required', Rule::in(['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'])],
            'location' => 'sometimes|required|string|max:255|not_regex:/<script/i',
            'is_remote' => 'boolean',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'is_salary_visible' => 'boolean',
            'min_experience' => 'sometimes|required|string|max:255|not_regex:/<script/i',
            'quota' => 'sometimes|required|integer|min:1',
            'description' => 'sometimes|required|string|not_regex:/<script/i',
            'expired_at' => 'sometimes|required|date|after:today',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */    public function messages(): array
    {
        return [
            'title.required' => 'Judul lowongan wajib diisi.',
            'title.string' => 'Judul lowongan harus berupa string.',
            'title.max' => 'Judul lowongan maksimal :max karakter.',
            'title.unique' => 'Lowongan dengan judul, tipe, dan lokasi ini sudah ada. Silakan gunakan judul lain.',
            'title.not_regex' => 'Judul lowongan mengandung karakter yang tidak diizinkan.',
            'job_type.required' => 'Tipe pekerjaan wajib diisi.',
            'job_type.in' => 'Tipe pekerjaan tidak valid.',
            'location.required' => 'Lokasi wajib diisi.',
            'location.string' => 'Lokasi harus berupa string.',
            'location.max' => 'Lokasi maksimal :max karakter.',
            'location.not_regex' => 'Lokasi mengandung karakter yang tidak diizinkan.',
            'is_remote.boolean' => 'Is remote harus berupa nilai boolean.',
            'salary_min.integer' => 'Gaji minimum harus berupa angka.',
            'salary_min.min' => 'Gaji minimum tidak boleh kurang dari :min.',
            'salary_max.integer' => 'Gaji maksimum harus berupa angka.',
            'salary_max.min' => 'Gaji maksimum tidak boleh kurang dari :min.',
            'salary_max.gte' => 'Gaji maksimum harus lebih besar atau sama dengan gaji minimum.',
            'min_experience.required' => 'Pengalaman minimum wajib diisi.',
            'min_experience.string' => 'Pengalaman minimum harus berupa string.',
            'min_experience.max' => 'Pengalaman minimum maksimal :max karakter.',
            'min_experience.not_regex' => 'Pengalaman minimum mengandung karakter yang tidak diizinkan.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota minimal :min.',
            'description.required' => 'Deskripsi lowongan wajib diisi.',
            'description.string' => 'Deskripsi lowongan harus berupa string.',
            'description.not_regex' => 'Deskripsi mengandung karakter yang tidak diizinkan.',
            'expired_at.required' => 'Tanggal kadaluarsa wajib diisi.',
            'expired_at.date' => 'Tanggal kadaluarsa tidak valid.',
            'expired_at.after' => 'Tanggal kadaluarsa harus setelah hari ini.',
        ];
    }
}
