<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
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
                'id' => '1',
                'contact_id' => '1',
                'role_id' => '1',
                'username' => 'admin',
                'password' => Hash::make('1234'),
                'remember_token' => Str::random(10),
                'status' => 1,
            ]
        ];

        $user = $this->faker->unique()->randomElement($lista);

        return $user;
    }

}
