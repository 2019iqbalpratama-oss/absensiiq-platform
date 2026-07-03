<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();

        Branch::create([

            'company_id' => $company->id,

            'code' => 'HO',

            'name' => 'Head Office',

            'phone' => '02112345678',

            'email' => 'ho@absensiiq.test',

            'address' => 'Jakarta',

            'city' => 'Jakarta',

            'province' => 'DKI Jakarta',

            'postal_code' => '10110',

            'latitude' => -6.200000,

            'longitude' => 106.816666,

            'radius' => 100,

            'is_head_office' => true,

            'is_active' => true,

        ]);

        Branch::factory(4)->create([

            'company_id' => $company->id,

        ]);
    }
}