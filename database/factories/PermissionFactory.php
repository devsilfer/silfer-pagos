<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Permission>
 */
class PermissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lista = [
            ["id" => "1", "role_id" => "1", "module_id" => "1", "status" => "1"],
            ["id" => "2", "role_id" => "1", "module_id" => "2", "status" => "1"],
            ["id" => "3", "role_id" => "1", "module_id" => "3", "status" => "1"],
            ["id" => "4", "role_id" => "1", "module_id" => "4", "status" => "1"],
            ["id" => "5", "role_id" => "1", "module_id" => "5", "status" => "1"],
            ["id" => "6", "role_id" => "2", "module_id" => "1", "status" => "1"],
            ["id" => "7", "role_id" => "2", "module_id" => "2", "status" => "1"],
            ["id" => "8", "role_id" => "2", "module_id" => "3", "status" => "1"],
            ["id" => "9", "role_id" => "2", "module_id" => "4", "status" => "1"],
            ["id" => "10", "role_id" => "2", "module_id" => "5", "status" => "1"],
            ["id" => "11", "role_id" => "3", "module_id" => "1", "status" => "1"],
            ["id" => "12", "role_id" => "3", "module_id" => "2", "status" => "1"],
            ["id" => "13", "role_id" => "3", "module_id" => "3", "status" => "1"],
            ["id" => "14", "role_id" => "3", "module_id" => "4", "status" => "1"],
            ["id" => "15", "role_id" => "3", "module_id" => "5", "status" => "1"],
            ["id" => "16", "role_id" => "4", "module_id" => "1", "status" => "1"],
            ["id" => "17", "role_id" => "4", "module_id" => "2", "status" => "1"],
            ["id" => "18", "role_id" => "4", "module_id" => "3", "status" => "1"],
            ["id" => "19", "role_id" => "4", "module_id" => "4", "status" => "1"],
            ["id" => "20", "role_id" => "4", "module_id" => "5", "status" => "1"]
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
