<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Investigation>
 */
class InvestigationFactory extends Factory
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
                "service_id" => "1",
                "investigation_type_id" => "1",
                "institution_id" => "1",
                "current_career_id" => "1",
                "desired_career_id" => "1",
                "current_degree_id" => "1",
                "desired_degree_id" => "2",
            ],
            [
                "id" => "2",
                "service_id" => "2",
                "investigation_type_id" => "2",
                "institution_id" => "2",
                "current_career_id" => "2",
                "desired_career_id" => "2",
                "current_degree_id" => "3",
                "desired_degree_id" => "4",
            ],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
