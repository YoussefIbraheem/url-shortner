<?php

namespace Database\Factories;

use App\Models\Link;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factories\Attributes\UseModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Link>
 */
class LinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'destination_url' => fake()->url(),
            'short_code' => fake()->unique()->regexify('[A-Za-z0-9]{6}'),
            'expires_at' => fake()->optional()->dateTimeBetween('+1 week', '+1 year'),
        ];
    }
}
