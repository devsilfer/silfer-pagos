<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InstitutionType>
 */
class InstitutionTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Universidad"],
            ["id" => "2", "name" => "Instituto"],
            ["id" => "3", "name" => "Colegio"]
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
