<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nik'   => $this->faker->unique()->numerify('##############'), 
            'kta'   => $this->faker->unique()->bothify('KTA-####'),        
            'name'  => $this->faker->name()
        ];
    }
}
