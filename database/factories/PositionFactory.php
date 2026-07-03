<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Position>
 */
class PositionFactory extends Factory
{
    protected $model = Position::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $positions = [

            ['code' => 'STF', 'name' => 'Staff', 'level' => 1],

            ['code' => 'SST', 'name' => 'Senior Staff', 'level' => 2],

            ['code' => 'SPV', 'name' => 'Supervisor', 'level' => 3],

            ['code' => 'ASM', 'name' => 'Assistant Manager', 'level' => 4],

            ['code' => 'MGR', 'name' => 'Manager', 'level' => 5],

            ['code' => 'GM', 'name' => 'General Manager', 'level' => 6],

            ['code' => 'DIR', 'name' => 'Director', 'level' => 7],
        ];

        $position = fake()->randomElement($positions);

        return [

            'department_id' => Department::factory(),

            'code' => $position['code'],

            'name' => $position['name'],

            'level' => $position['level'],

            'description' => fake()->sentence(),

            'is_active' => true,

        ];
    }
}