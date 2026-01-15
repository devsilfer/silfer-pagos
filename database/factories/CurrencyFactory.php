<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Module>
 */
class CurrencyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "soles" , "symbol" => "S/", "country" => "Perú"],
            ["id" => "2", "name" => "dólares" , "symbol" => "$", "country" => "Estados Unidos"],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
