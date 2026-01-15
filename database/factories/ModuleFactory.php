<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Module>
 */
class ModuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "name" => "Seguridad"],
            ["id" => "2", "name" => "CRM"],
            ["id" => "3", "name" => "Investigación"],
            ["id" => "4", "name" => "Proyectos"],
            ["id" => "5", "name" => "Configuracion"]
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
