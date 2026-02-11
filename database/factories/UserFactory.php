<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'account_type'  => 2 ,
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'country_code' => '+20',
            'phone' => $this->faker->phoneNumber(),
            'date_of_birth' => $this->faker->date,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'verified' => rand(1,2) ,
            'status' => rand(1,2) ,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
