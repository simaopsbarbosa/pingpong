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
        return [
            'body' => $this->faker->paragraph,
            'author_id' => User::factory(),     
            'question_id' => Question::factory(), 
            'created_at' => now(),
            'edited_at' => now(),
        ];
    }
}