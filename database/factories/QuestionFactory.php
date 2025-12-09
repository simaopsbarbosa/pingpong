<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition()
    {
        $createdAt = now()->subSeconds(rand(1, 86400)); // 1 second to 1 day ago

        return [
            'title' => $this->faker->sentence,
            'body' => $this->faker->paragraph,
            'author_id' => User::factory(),
            'created_at' => $createdAt,
            'edited_at' => $createdAt,
        ];
    }
}
