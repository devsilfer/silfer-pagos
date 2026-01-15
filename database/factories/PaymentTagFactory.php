<?php


namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentTag>
 */
class PaymentTagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {

        $lista = [
            ["id" => "1", "name" => "Ninguno"],
            ["id" => "2", "name" => "Tranferencia"],
            ["id" => "3", "name" => "Efectivo"],
            ["id" => "4", "name" => "pos"],
        ];

        $PaymentTag = $this->faker->unique()->randomElement($lista);

        return $PaymentTag;
    }
}
