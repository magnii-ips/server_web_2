<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $images = fake()->randomElement([
            ['preview.jpg', 'full.jpeg'],
            ['preview_2.jpg', 'full_2.jpeg'],
        ]);

        return [
            'name' => fake()->realText(40),
            'shortDesc' => fake()->realText(100),
            'desc' => fake()->realText(600),
            'preview_image' => $images[0],
            'full_image' => $images[1],
            'date' => fake()->date(),
        ];
    }
}