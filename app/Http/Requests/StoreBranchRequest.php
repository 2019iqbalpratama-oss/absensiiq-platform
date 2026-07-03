<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBranchRequest extends FormRequest
{
    /**
     * Authorize Request
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            'company_id' => [
                'required',
                'exists:companies,id',
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('branches', 'code')
                    ->where('company_id', $this->company_id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'province' => [
                'nullable',
                'string',
                'max:100',
            ],

            'postal_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'radius' => [
                'required',
                'integer',
                'min:10',
                'max:1000',
            ],

            'is_head_office' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

        ];
    }

    /**
     * Validation Messages
     */
    public function messages(): array
    {
        return [

            'company_id.required' => 'Perusahaan wajib dipilih.',
            'company_id.exists'   => 'Perusahaan tidak ditemukan.',

            'code.required' => 'Kode cabang wajib diisi.',
            'code.unique'   => 'Kode cabang sudah digunakan pada perusahaan ini.',

            'name.required' => 'Nama cabang wajib diisi.',

            'email.email' => 'Format email tidak valid.',

            'latitude.between' => 'Latitude tidak valid.',
            'longitude.between' => 'Longitude tidak valid.',

            'radius.required' => 'Radius absensi wajib diisi.',
            'radius.min' => 'Radius minimal 10 meter.',
            'radius.max' => 'Radius maksimal 1000 meter.',

        ];
    }

    /**
     * Attribute Names
     */
    public function attributes(): array
    {
        return [

            'company_id' => 'perusahaan',

            'code' => 'kode cabang',

            'name' => 'nama cabang',

            'phone' => 'nomor telepon',

            'email' => 'email',

            'address' => 'alamat',

            'city' => 'kota',

            'province' => 'provinsi',

            'postal_code' => 'kode pos',

            'latitude' => 'latitude',

            'longitude' => 'longitude',

            'radius' => 'radius absensi',

        ];
    }
}