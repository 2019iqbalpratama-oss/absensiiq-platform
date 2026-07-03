<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [

            'IT' => [

                ['code' => 'ITDIR', 'name' => 'IT Director', 'level' => 7],
                ['code' => 'ITMGR', 'name' => 'IT Manager', 'level' => 5],
                ['code' => 'SYSAN', 'name' => 'System Analyst', 'level' => 3],
                ['code' => 'BEDEV', 'name' => 'Backend Developer', 'level' => 2],
                ['code' => 'FEDEV', 'name' => 'Frontend Developer', 'level' => 2],
                ['code' => 'MOBDEV', 'name' => 'Mobile Developer', 'level' => 2],
                ['code' => 'ITSUP', 'name' => 'IT Support', 'level' => 1],

            ],

            'HR' => [

                ['code' => 'HRMGR', 'name' => 'HR Manager', 'level' => 5],
                ['code' => 'HRSPV', 'name' => 'HR Supervisor', 'level' => 3],
                ['code' => 'HRSTF', 'name' => 'HR Staff', 'level' => 1],

            ],

            'FIN' => [

                ['code' => 'FINMGR', 'name' => 'Finance Manager', 'level' => 5],
                ['code' => 'ACC', 'name' => 'Accountant', 'level' => 2],
                ['code' => 'FINSTF', 'name' => 'Finance Staff', 'level' => 1],

            ],

            'MKT' => [

                ['code' => 'MKTMGR', 'name' => 'Marketing Manager', 'level' => 5],
                ['code' => 'SEO', 'name' => 'SEO Specialist', 'level' => 2],
                ['code' => 'CONTENT', 'name' => 'Content Creator', 'level' => 2],

            ],

            'OPS' => [

                ['code' => 'OPSMGR', 'name' => 'Operation Manager', 'level' => 5],
                ['code' => 'OPSSTF', 'name' => 'Operation Staff', 'level' => 1],

            ],

        ];

        foreach ($positions as $departmentCode => $items) {

            $department = Department::where('code', $departmentCode)->first();

            if (! $department) {
                continue;
            }

            foreach ($items as $position) {

                Position::updateOrCreate(
                    [
                        'department_id' => $department->id,
                        'code' => $position['code'],
                    ],
                    [
                        'name' => $position['name'],
                        'level' => $position['level'],
                        'description' => $position['name'],
                        'is_active' => true,
                    ]
                );

            }

        }
    }
}