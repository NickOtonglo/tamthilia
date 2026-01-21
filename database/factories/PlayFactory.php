<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Play>
 */
class PlayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->sentence();
        
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'collaboration' => fake()->randomElement(['open', 'closed']),
            'synopsis' => fake()->optional()->paragraph(),
            'max_acts' => fake()->numberBetween(1, 4),
            'language' => fake()->randomElement(['en', 'fr', 'es', 'de']),
            // 'user_id' => User::pluck('id')->random(),
        ];
    }
}
