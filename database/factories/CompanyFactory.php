<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companyName = fake()->company();

        return [

            'code' => strtoupper(fake()->unique()->bothify('CMP###')),

            'name' => $companyName,

            'email' => fake()->companyEmail(),

            'phone' => fake()->phoneNumber(),

            'website' => 'https://'.Str::slug($companyName).'.co.id',

            'address' => fake()->address(),

            'city' => fake()->city(),

            'province' => fake()->state(),

            'postal_code' => fake()->postcode(),

            'country' => 'Indonesia',

            'timezone' => 'Asia/Jakarta',

            'logo' => null,

            'is_active' => true,
        ];
    }
}