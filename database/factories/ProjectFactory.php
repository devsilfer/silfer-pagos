<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            [
                "id" => "1",
                "service_id" => "3",
                "code" => "111",
                "name" => "Proyecto 1",
                "sector" => "1",
                "product" => "1",
            ],
            [
                "id" => "2",
                "service_id" => "4",
                "code" => "222",
                "name" => "Proyecto 2",
                "sector" => "2",
                "product" => "2",
            ],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
