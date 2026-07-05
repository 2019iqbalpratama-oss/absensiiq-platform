<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::updateOrCreate(
            [
                'code' => 'ABS',
            ],
            [
                'name' => 'ABSENSIIQ TECHNOLOGY',

                'email' => 'info@absensiiq.com',

                'phone' => '+62 21 5555 1234',

                'website' => 'https://absensiiq.com',

                'address' => 'Jl. Jenderal Sudirman No. 88',

                'city' => 'Jakarta',

                'province' => 'DKI Jakarta',

                'postal_code' => '10220',

                'country' => 'Indonesia',

                'timezone' => 'Asia/Jakarta',

                'logo' => null,

                'is_active' => true,
            ]
        );
    }
}