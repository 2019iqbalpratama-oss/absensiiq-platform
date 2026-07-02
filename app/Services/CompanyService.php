<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanyService
{
    /**
     * Simpan Company Baru
     */
    public function store(array $data): Company
    {
        return DB::transaction(function () use ($data) {

            // Upload Logo
            if (isset($data['logo'])) {

                $data['logo'] = $data['logo']->store(
                    'company',
                    'public'
                );
            }

            return Company::create($data);

        });
    }

    /**
     * Update Company
     */
    public function update(Company $company, array $data): Company
    {
        return DB::transaction(function () use ($company, $data) {

            if (isset($data['logo'])) {

                if ($company->logo) {
                    Storage::disk('public')->delete($company->logo);
                }

                $data['logo'] = $data['logo']->store(
                    'company',
                    'public'
                );
            }

            $company->update($data);

            return $company;

        });
    }

    /**
     * Hapus Company
     */
    public function destroy(Company $company): void
    {
        DB::transaction(function () use ($company) {

            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $company->delete();

        });
    }
}