<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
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
                "customer_id" => "1",
                "amount" => "1000",
                "currency_id" => "1",
                "start_date" => "2024-02-21",
                "due_date" => "2024-03-21",
                "service_status_id" => "1"
            ],
            [
                "id" => "2",
                "customer_id" => "2",
                "amount" => "2000",
                "currency_id" => "1",
                "start_date" => "2024-02-21",
                "due_date" => "2024-03-21",
                "service_status_id" => "2"
            ],
            [
                "id" => "3",
                "customer_id" => "1",
                "amount" => "10000",
                "currency_id" => "1",
                "start_date" => "2024-02-21",
                "due_date" => "2024-03-21",
                "service_status_id" => "1"
            ],
            [
                "id" => "4",
                "customer_id" => "2",
                "amount" => "20000",
                "currency_id" => "1",
                "start_date" => "2024-02-21",
                "due_date" => "2024-03-21",
                "service_status_id" => "2"
            ],
        ];

        $valor = $this->faker->unique()->randomElement($lista);

        return $valor;
    }
}
