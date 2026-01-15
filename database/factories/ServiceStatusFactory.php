<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Career>
 */
class ServiceStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Finalizado", "color" => "#1acf17"],
            ["id" => "2", "name" => "En proceso", "color" => "#d7c823"],
            ["id" => "3", "name" => "Cancelado", "color" => "#bc2020"],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
