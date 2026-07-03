<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DepartmentService
{
    /**
     * Get All Departments
     */
    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return Department::with('company')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Store Department
     */
    public function store(array $data): Department
    {
        return DB::transaction(function () use ($data) {

            return Department::create($data);

        });
    }

    /**
     * Update Department
     */
    public function update(
        Department $department,
        array $data
    ): Department {

        return DB::transaction(function () use ($department, $data) {

            $department->update($data);

            return $department;

        });
    }

    /**
     * Delete Department
     */
    public function destroy(
        Department $department
    ): void {

        DB::transaction(function () use ($department) {

            $department->delete();

        });

    }

    /**
     * Restore Department
     */
    public function restore(int $id): void
    {
        Department::withTrashed()
            ->findOrFail($id)
            ->restore();
    }

    /**
     * Force Delete Department
     */
    public function forceDelete(int $id): void
    {
        Department::withTrashed()
            ->findOrFail($id)
            ->forceDelete();
    }
}