<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => rand(1, 6),
            'name' => json_encode([
                'uz' => fake()->sentence(4),
                'ru' => "Стол",
            ]),
            'price' => rand(50000, 10000000),
            'description' => json_encode([
                'uz' => fake()->paragraph(5),
                'ru' => "Стеклянный журнальный столик",
            ])
        ];
    }
}
