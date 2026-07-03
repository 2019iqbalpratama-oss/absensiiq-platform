<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CompanyService
{
    /**
     * Get All Companies
     */
    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return Company::latest()->paginate($perPage);
    }

    /**
     * Store Company
     */
    public function store(array $data): Company
    {
        return DB::transaction(function () use ($data) {

            if (
                isset($data['logo']) &&
                $data['logo'] instanceof UploadedFile
            ) {
                $data['logo'] = $this->uploadLogo($data['logo']);
            }

            return Company::create($data);

        });
    }

    /**
     * Update Company
     */
    public function update(
        Company $company,
        array $data
    ): Company {

        return DB::transaction(function () use ($company, $data) {

            if (
                isset($data['logo']) &&
                $data['logo'] instanceof UploadedFile
            ) {

                $this->deleteLogo($company->logo);

                $data['logo'] = $this->uploadLogo($data['logo']);
            }

            $company->update($data);

            return $company;

        });
    }

    /**
     * Soft Delete Company
     */
    public function destroy(Company $company): void
    {
        DB::transaction(function () use ($company) {

            $this->deleteLogo($company->logo);

            $company->delete();

        });
    }

    /**
     * Restore Company
     */
    public function restore(int $id): void
    {
        Company::withTrashed()
            ->findOrFail($id)
            ->restore();
    }

    /**
     * Force Delete Company
     */
    public function forceDelete(int $id): void
    {
        DB::transaction(function () use ($id) {

            $company = Company::withTrashed()->findOrFail($id);

            $this->deleteLogo($company->logo);

            $company->forceDelete();

        });
    }

    /**
     * Upload Logo
     */
    private function uploadLogo(
        UploadedFile $file
    ): string {

        return $file->store(
            'companies',
            'public'
        );
    }

    /**
     * Delete Logo
     */
    private function deleteLogo(
        ?string $path
    ): void {

        if (
            $path &&
            Storage::disk('public')->exists($path)
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}