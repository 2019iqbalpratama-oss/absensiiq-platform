<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [

            'company_id' => Company::factory(),

            'code' => strtoupper($this->faker->unique()->lexify('BR???')),

            'name' => $this->faker->company() . ' Branch',

            'phone' => $this->faker->phoneNumber(),

            'email' => $this->faker->companyEmail(),

            'address' => $this->faker->address(),

            'city' => $this->faker->city(),

            'province' => $this->faker->state(),

            'postal_code' => $this->faker->postcode(),

            'latitude' => -6.200000,

            'longitude' => 106.816666,

            'radius' => 100,

            'is_head_office' => false,

            'is_active' => true,

        ];
    }
}