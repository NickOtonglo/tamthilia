<?php

namespace Database\Factories;

use App\Models\Act;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dialogue>
 */
class DialogueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'text' => fake()->sentence(),
            // 'user_id' => User::pluck('id')->random(),
            // 'act_id' => Act::pluck('id')->random(),
        ];
    }
}
