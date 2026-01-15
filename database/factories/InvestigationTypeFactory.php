<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InvestigationType>
 */
class InvestigationTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Tesis"],
            ["id" => "2", "name" => "Maestría"],
            ["id" => "3", "name" => "Proyecto"],
            ["id" => "4", "name" => "Artículo de Revisión"],
            ["id" => "5", "name" => "Artículo de Artículo Original"]
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
