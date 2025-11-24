<?php

namespace Database\Factories;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    public function definition()
    {
        $createdAt = now()->subSeconds(rand(1, 86400)); // 1 second to 1 day ago
        return [
            'body' => $this->faker->paragraph,
            'author_id' => User::factory(),     
            'question_id' => Question::factory(), 
            'created_at' => $createdAt,
            'edited_at' => $createdAt,
        ];
    }
}