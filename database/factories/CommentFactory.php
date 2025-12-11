<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\User;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition()
    {   
        $createdAt = now()->subSeconds(rand(1, 86400)); // 1 second to 1 day ago

        return [
            'body' => $this->faker->sentence,
            'author_id' => User::factory(),
            'question_id' => Question::factory(),
            'created_at' => $createdAt,
            'edited_at' => $createdAt,
        ];
    }
}