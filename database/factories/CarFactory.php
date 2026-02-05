<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Car::class;
    public function definition(): array
    {
        return [
            "rendszam" => fake()->unique()->regexify("[A-Z]{2}-[A-Z]{2}-[1-9]{3}"),
            "szin" => fake()->colorName(),
            "fogyasztas" => fake()->randomFloat(2,4,12),
            "marka" => fake()->randomElement(["BMW","Audi","Volkswagen","Renault","Kia","BYD","Tesla","Ford"])
        ];
    }
}
