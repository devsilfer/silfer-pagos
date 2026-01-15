<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Degree>
 */
class DegreeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Pregrado"],
            ["id" => "2", "name" => "Posgrado"],
            ["id" => "3", "name" => "Bachiller"],
            ["id" => "4", "name" => "Maestría"],
            ["id" => "5", "name" => "Doctorado"],
            ["id" => "6", "name" => "Licenciado"]
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
