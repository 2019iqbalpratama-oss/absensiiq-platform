<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            'company_code' => [
                'required',
                'string',
                'max:20',
                'unique:companies,company_code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'website' => [
                'nullable',
                'url',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

        ];
    }

    /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [

            'company_code.required' => 'Kode perusahaan wajib diisi.',

            'company_code.unique' => 'Kode perusahaan sudah digunakan.',

            'name.required' => 'Nama perusahaan wajib diisi.',

            'email.email' => 'Format email tidak valid.',

            'website.url' => 'Format website tidak valid.',

            'logo.image' => 'Logo harus berupa gambar.',

            'logo.max' => 'Ukuran logo maksimal 2 MB.',

        ];
    }
}