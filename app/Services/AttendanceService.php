<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;

class AttendanceService
{
    /**
     * Attendance Recognition
     */
    public function recognize(array $data)
    {
        $employee = Employee::where(
            'employee_code',
            $data['employee_code']
        )->first();

        if (!$employee) {

            return [

                'success' => false,

                'message' => 'Employee not found.'

            ];

        }

        $attendance = Attendance::firstOrCreate(

            [

                'employee_id' => $employee->id,

                'attendance_date' => now()->toDateString()

            ],

            [

                'check_in' => now(),

                'confidence' => $data['confidence'],

                'photo' => $data['photo'] ?? null,

                'device' => $data['device'] ?? 'Recognition Service',

                'status' => 'present'

            ]

        );

        return [

            'success' => true,

            'attendance' => $attendance

        ];
    }
}