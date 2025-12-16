<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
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
        return [
            'name' => ['sometimes', 'string', 'max:255', 'not_regex:/<script/i'],
            'address' => ['sometimes', 'string', 'max:500', 'not_regex:/<script/i'],
            'sector' => ['nullable', 'string', 'max:255', 'not_regex:/<script/i'],
            'size' => ['nullable', 'string', 'in:1-10,11-50,51-100,101-500,501-1000,1000+'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // 2MB max
            'about' => ['nullable', 'string', 'max:2000', 'not_regex:/<script/i'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.sometimes' => 'Nama perusahaan wajib diisi.',
            'name.not_regex' => 'Nama perusahaan mengandung karakter yang tidak diizinkan.',
            'address.sometimes' => 'Alamat perusahaan wajib diisi.',
            'address.not_regex' => 'Alamat perusahaan mengandung karakter yang tidak diizinkan.',
            'sector.not_regex' => 'Sektor perusahaan mengandung karakter yang tidak diizinkan.',
            'size.in' => 'Ukuran perusahaan tidak valid.',
            'website.url' => 'Format website tidak valid.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat jpeg, png, jpg, atau gif.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
            'about.max' => 'Deskripsi perusahaan maksimal 2000 karakter.',
            'about.not_regex' => 'Deskripsi perusahaan mengandung karakter yang tidak diizinkan.',
        ];
    }
}
