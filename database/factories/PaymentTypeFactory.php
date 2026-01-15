<?php


namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentType>
 */
class PaymentTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {

        $lista = [
            ["id" => "1", "name" => "Ninguno" , "payment_tag_id" => "1"],
            ["id" => "2", "name" => "BCP" , "payment_tag_id" => "2"],
            ["id" => "3", "name" => "Yape" , "payment_tag_id" => "2"],
            ["id" => "4", "name" => "Plin" , "payment_tag_id" => "2"],
            ["id" => "5", "name" => "Efectivo" , "payment_tag_id" => "3"],
        ];

        $PaymentType = $this->faker->unique()->randomElement($lista);

        return $PaymentType;
    }
}
