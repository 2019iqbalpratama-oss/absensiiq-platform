<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class AttendanceService
{
    /**
     * Recognition Entry Point
     */
    public function recognize(array $data): array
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

        $today = Carbon::today();

        $attendance = Attendance::where(
            'employee_id',
            $employee->id
        )

        ->whereDate(
            'attendance_date',
            $today
        )

        ->first();

        /*
        |--------------------------------------------------------------------------
        | CHECK IN
        |--------------------------------------------------------------------------
        */

        if (!$attendance) {

            $attendance = Attendance::create([

                'employee_id' => $employee->id,

                'attendance_date' => $today,

                'check_in' => now(),

                'check_out' => null,

                'confidence' => $data['confidence'],

                'photo' => $data['photo'] ?? null,

                'device' => $data['device'] ?? 'Recognition Service',

                'status' => 'present'

            ]);

            return [

                'success' => true,

                'action' => 'check_in',

                'attendance' => $attendance

            ];

        }

        /*
        |--------------------------------------------------------------------------
        | CHECK OUT
        |--------------------------------------------------------------------------
        */

        if (is_null($attendance->check_out)) {

            $attendance->update([

                'check_out' => now(),

                'confidence' => $data['confidence'],

                'photo' => $data['photo'] ?? $attendance->photo,

                'device' => $data['device'] ?? $attendance->device

            ]);

            return [

                'success' => true,

                'action' => 'check_out',

                'attendance' => $attendance->fresh()

            ];

        }

        /*
        |--------------------------------------------------------------------------
        | ALREADY COMPLETED
        |--------------------------------------------------------------------------
        */

        return [

            'success' => true,

            'action' => 'ignored',

            'message' => 'Attendance already completed today.',

            'attendance' => $attendance

        ];
    }
}