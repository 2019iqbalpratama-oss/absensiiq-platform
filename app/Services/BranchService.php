<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BranchService
{
    /**
     * Get All Branches
     */
    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return Branch::with('company')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Store Branch
     */
    public function store(array $data): Branch
    {
        return DB::transaction(function () use ($data) {

            return Branch::create($data);

        });
    }

    /**
     * Update Branch
     */
    public function update(
        Branch $branch,
        array $data
    ): Branch {

        return DB::transaction(function () use ($branch, $data) {

            $branch->update($data);

            return $branch;

        });

    }

    /**
     * Soft Delete Branch
     */
    public function destroy(
        Branch $branch
    ): void {

        DB::transaction(function () use ($branch) {

            $branch->delete();

        });

    }

    /**
     * Restore Branch
     */
    public function restore(int $id): void
    {
        Branch::withTrashed()
            ->findOrFail($id)
            ->restore();
    }

    /**
     * Force Delete Branch
     */
    public function forceDelete(int $id): void
    {
        Branch::withTrashed()
            ->findOrFail($id)
            ->forceDelete();
    }
}