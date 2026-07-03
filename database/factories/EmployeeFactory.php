<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);

        return [

            /*
            |--------------------------------------------------------------------------
            | Organization
            |--------------------------------------------------------------------------
            */

            'company_id'    => Company::factory(),
            'department_id' => Department::factory(),
            'position_id'   => Position::factory(),
            'shift_id'      => Shift::factory(),

            /*
            |--------------------------------------------------------------------------
            | Identity
            |--------------------------------------------------------------------------
            */

            'employee_code' => 'EMP' . fake()->unique()->numerify('######'),

            'full_name' => fake()->name(),

            'nickname' => fake()->firstName(),

            'gender' => $gender,

            'birth_place' => fake()->city(),

            'birth_date' => fake()->dateTimeBetween('-45 years', '-20 years'),

            /*
            |--------------------------------------------------------------------------
            | Contact
            |--------------------------------------------------------------------------
            */

            'email' => fake()->unique()->safeEmail(),

            'phone' => fake()->phoneNumber(),

            'address' => fake()->address(),

            /*
            |--------------------------------------------------------------------------
            | Employment
            |--------------------------------------------------------------------------
            */

            'join_date' => fake()->dateTimeBetween('-10 years', 'now'),

            'employment_status' => fake()->randomElement([
                'probation',
                'permanent',
                'contract',
                'intern',
            ]),

            'employment_type' => fake()->randomElement([
                'full_time',
                'part_time',
                'freelance',
            ]),

            /*
            |--------------------------------------------------------------------------
            | Face Recognition
            |--------------------------------------------------------------------------
            */

            'face_registered' => fake()->boolean(80),

            'photo' => null,

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            'is_active' => true,
        ];
    }
}