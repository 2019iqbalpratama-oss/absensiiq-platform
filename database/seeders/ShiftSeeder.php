<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::where('code', 'ABS')->firstOrFail();

        $shifts = [

            [
                'code' => 'PG',
                'name' => 'Shift Pagi',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'break_start' => '12:00:00',
                'break_end' => '13:00:00',
                'late_tolerance' => 15,
                'is_night_shift' => false,
            ],

            [
                'code' => 'SG',
                'name' => 'Shift Siang',
                'start_time' => '13:00:00',
                'end_time' => '21:00:00',
                'break_start' => '17:00:00',
                'break_end' => '18:00:00',
                'late_tolerance' => 15,
                'is_night_shift' => false,
            ],

            [
                'code' => 'ML',
                'name' => 'Shift Malam',
                'start_time' => '21:00:00',
                'end_time' => '06:00:00',
                'break_start' => '01:00:00',
                'break_end' => '02:00:00',
                'late_tolerance' => 15,
                'is_night_shift' => true,
            ],

        ];

        foreach ($shifts as $shift) {

            Shift::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'code' => $shift['code'],
                ],
                [
                    'name' => $shift['name'],
                    'start_time' => $shift['start_time'],
                    'end_time' => $shift['end_time'],
                    'break_start' => $shift['break_start'],
                    'break_end' => $shift['break_end'],
                    'late_tolerance' => $shift['late_tolerance'],
                    'is_night_shift' => $shift['is_night_shift'],
                    'is_active' => true,
                ]
            );

        }
    }
}