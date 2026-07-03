<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'company_id' => Company::factory(),

            'code' => strtoupper(fake()->unique()->bothify('DEP###')),

            'name' => fake()->randomElement([
                'Information Technology',
                'Human Resource',
                'Finance',
                'Marketing',
                'Operational',
                'Production',
                'Purchasing',
            ]),

            'description' => fake()->sentence(),

            'is_active' => true,

        ];
    }
}