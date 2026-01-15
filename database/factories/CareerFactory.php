<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Career>
 */
class CareerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Ingeniería de Sistemas"],
            ["id" => "2", "name" => "Ingeniería Industrial"],
            ["id" => "3", "name" => "Ingeniería Civil"],
            ["id" => "4", "name" => "Administración"],
            ["id" => "5", "name" => "Contabilidad"]
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
