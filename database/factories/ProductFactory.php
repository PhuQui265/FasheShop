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
    public function definition()
    {
        return [
            "MASP" => "FS".$this->faker->randomNumber(5, true),
            "TENSP" => $this->faker->unique()->name(),
            "HINHANH" => $this->faker->imageUrl(640, 480,
                'products', true, 'Faker Image'),
            "DVT" => $this->faker->word(),
            "NUOCSX" => $this->faker->country,
            "GIA" => $this->faker->randomFloat(0, 0, 1000),
            "MOTA" => $this->faker->paragraph(),
        ];
    }
}
