<?php

namespace Database\Factories;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'title'   => $this->faker->sentence(5),
            'content' => $this->faker->paragraph(6),
            'user_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
