<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Career>
 */
class ContactMeanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Whatsapp"],
            ["id" => "2", "name" => "Facebook"],
            ["id" => "3", "name" => "Folleto"],
            ["id" => "4", "name" => "Tik Tok"],
            ["id" => "5", "name" => "Instagram"],
            ["id" => "6", "name" => "Recomendación"],    
            ["id" => "7", "name" => "Carta de presentación"],
            ["id" => "8", "name" => "Otros"],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
