<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


class GenreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                '小説',
                'ビジネス',
                '技術書',
                '自己啓発',
                'エッセイ',
                '歴史',
                '科学',
                '芸術',
                '料理',
                '旅行',
            ])
        ];
    }
}
