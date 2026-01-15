<?php


namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {

        $lista = [
            ["id" => "1", "name" => "Superadmin"],
            ["id" => "2", "name" => "Gerencia"],
            ["id" => "3", "name" => "Coordinador"],
            ["id" => "4", "name" => "Secretaria"],
        ];

        $Role = $this->faker->unique()->randomElement($lista);

        return $Role;
    }
}
