<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Institution>
 */
class InstitutionFactory extends Factory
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
                "name" => "Universidad Nacional del Callao",
                "vat" => "20138705944",
                "abbreviation" => "UNAC",
                "institution_type_id" => "1"
            ],
            [
                "id" => "2",
                "name" => "Universidad César Vallejo",
                "vat" => "20164113532",
                "abbreviation" => "UCV",
                "institution_type_id" => "1"
            ],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
