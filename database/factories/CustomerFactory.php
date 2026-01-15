<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class CustomerFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $lista=[
            [
                'contact_id' => "3",
                'registration_date' => "1999-05-03",
            ],
            [
                'contact_id' => "4",
                'registration_date' => "1999-05-03",
            ]
        ];

        $Customer = $this->faker->unique()->randomElement($lista);

        return $Customer;
    }

}
