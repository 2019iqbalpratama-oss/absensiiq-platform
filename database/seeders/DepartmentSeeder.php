<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::where('code', 'ABS')->firstOrFail();

        $departments = [

            [
                'code' => 'IT',
                'name' => 'Information Technology',
                'description' => 'Responsible for software development, infrastructure, and technical support.',
            ],

            [
                'code' => 'HR',
                'name' => 'Human Resource',
                'description' => 'Responsible for employee management and recruitment.',
            ],

            [
                'code' => 'FIN',
                'name' => 'Finance',
                'description' => 'Responsible for budgeting, accounting, and financial reporting.',
            ],

            [
                'code' => 'MKT',
                'name' => 'Marketing',
                'description' => 'Responsible for branding, promotion, and customer acquisition.',
            ],

            [
                'code' => 'OPS',
                'name' => 'Operational',
                'description' => 'Responsible for daily operational activities.',
            ],

        ];

        foreach ($departments as $department) {

            Department::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'code' => $department['code'],
                ],
                [
                    'name' => $department['name'],
                    'description' => $department['description'],
                    'is_active' => true,
                ]
            );

        }
    }
}