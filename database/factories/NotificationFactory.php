<?php

namespace Database\Factories;

use App\Models\Answer;
use App\Models\User;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), 
            'content' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(['Answer Posted', 'Vote Received', 'General']),
            'link' => '/some/random/url',
            'is_read' => false,
            'snoozed_until' => null,
            'created_at' => now(),
        ];
    }

    public function read()
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
        ]);
    }
}
