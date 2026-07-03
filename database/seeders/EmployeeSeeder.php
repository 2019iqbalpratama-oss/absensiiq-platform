<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::where('code', 'ABS')->firstOrFail();

        $employees = [

            [
                'employee_code' => 'EMP000001',
                'full_name' => 'Budi Santoso',
                'nickname' => 'Budi',
                'gender' => 'male',
                'birth_place' => 'Jakarta',
                'birth_date' => '1995-01-15',
                'email' => 'budi@absensiiq.com',
                'phone' => '081234567890',
                'address' => 'Jakarta',
                'join_date' => '2024-01-01',
                'employment_status' => 'permanent',
                'employment_type' => 'full_time',
                'department' => 'IT',
                'position' => 'ITMGR',
                'shift' => 'PG',
            ],

            [
                'employee_code' => 'EMP000002',
                'full_name' => 'Siti Aminah',
                'nickname' => 'Siti',
                'gender' => 'female',
                'birth_place' => 'Bandung',
                'birth_date' => '1998-05-20',
                'email' => 'siti@absensiiq.com',
                'phone' => '081234567891',
                'address' => 'Bandung',
                'join_date' => '2024-02-01',
                'employment_status' => 'permanent',
                'employment_type' => 'full_time',
                'department' => 'HR',
                'position' => 'HRSTF',
                'shift' => 'PG',
            ],

            [
                'employee_code' => 'EMP000003',
                'full_name' => 'Ahmad Fauzi',
                'nickname' => 'Ahmad',
                'gender' => 'male',
                'birth_place' => 'Surabaya',
                'birth_date' => '1997-08-10',
                'email' => 'ahmad@absensiiq.com',
                'phone' => '081234567892',
                'address' => 'Surabaya',
                'join_date' => '2024-03-01',
                'employment_status' => 'contract',
                'employment_type' => 'full_time',
                'department' => 'FIN',
                'position' => 'ACC',
                'shift' => 'PG',
            ],

        ];

        foreach ($employees as $item) {

            $department = Department::where('code', $item['department'])->firstOrFail();

            $position = Position::where('department_id', $department->id)
                ->where('code', $item['position'])
                ->firstOrFail();

            $shift = Shift::where('company_id', $company->id)
                ->where('code', $item['shift'])
                ->firstOrFail();

            Employee::updateOrCreate(
                [
                    'employee_code' => $item['employee_code'],
                ],
                [
                    'company_id' => $company->id,
                    'department_id' => $department->id,
                    'position_id' => $position->id,
                    'shift_id' => $shift->id,

                    'full_name' => $item['full_name'],
                    'nickname' => $item['nickname'],
                    'gender' => $item['gender'],
                    'birth_place' => $item['birth_place'],
                    'birth_date' => $item['birth_date'],

                    'email' => $item['email'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],

                    'join_date' => $item['join_date'],
                    'employment_status' => $item['employment_status'],
                    'employment_type' => $item['employment_type'],

                    'face_registered' => false,
                    'photo' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}