<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $lista=[
                [
                    'id' => 1,
                    'email'=>'alania.chalan.jolhfred@gmail.com',
                    'identification_type'=>'DNI',
                    'identification_number'=>'75771047',
                    'firstname'=>'Jolhfred',
                    'lastname'=>'Alania Chalan',
                    'phone1' => '987654321',
                    'genre'=>'Masculino',
                    'birthday'=>'1990-01-01',
                    'address' => 'Carabayllo',
                    'is_company' => '0',
                    // 'vat' => "20757710477",
                    // 'company_name' => 'Microsoft',
                    // 'company_abbreviation' => "MS",
                    'ubigeo_id' => "010101"
                ],
                [
                    'id' => 2,
                    'email'=>'correo1@gmail.com',
                    'identification_type'=>'DNI',
                    'identification_number'=>'73223649',
                    'firstname'=>'Jefferson',
                    'lastname'=>'Huaman Perez',
                    'phone1' => '987654321',
                    'genre'=>'Masculino',
                    'birthday'=>'1990-01-01',
                    'address' => 'Carabayllo',
                    'is_company' => '0',
                    // 'vat' => "20757710477",
                    // 'company_name' => 'Microsoft',
                    // 'company_abbreviation' => "MS",
                    'ubigeo_id' => "010101"
                ],
                [
                    'id' => 3,
                    'email'=>'correo2@gmail.com',
                    'identification_type'=>'DNI',
                    'identification_number'=>'75771047',
                    'firstname'=>'Maria',
                    'lastname'=>'Castro',
                    'phone1' => '987654321',
                    'genre'=>'Femenino',
                    'birthday'=>'1990-01-01',
                    'address' => 'Carabayllo',
                    'is_company' => '0',
                    // 'vat' => "20757710477",
                    // 'company_name' => 'Microsoft',
                    // 'company_abbreviation' => "MS",
                    'ubigeo_id' => "010101"
                ],
                [
                    'id' => 4,
                    'email'=>'correo3@gmail.com',
                    'identification_type'=>'DNI',
                    'identification_number'=>'88888888',
                    'firstname'=>'Bill',
                    'lastname'=>'Gates',
                    'phone1' => '987654321',
                    // 'genre'=>'Masculino',
                    // 'birthday'=>'1990-01-01',
                    'address' => 'Carabayllo',
                    'is_company' => '1',
                    'vat' => "20757710477",
                    'company_name' => 'Microsoft',
                    'company_abbreviation' => "MS",
                    'ubigeo_id' => "010101"
                ],
            ];

        $user = $this->faker->unique()->randomElement($lista);

        return $user;

        // return
        // [
        //     'email' => $this->faker->unique()->safeEmail,
        //     'identification_type' => 1,
        //     'identification_number' => "12345678",
        //     'password' => Hash::make("1234"),
        //     'nombres' => $this->faker->unique()->firstname,
        //     'apellido_pa' => $this->faker->unique()->lastName,
        //     'apellido_ma' => $this->faker->unique()->lastName,
        //     'fecnac' => $this->faker->dateTimeBetween('1990-01-01', '2005-12-31')->format('Y-m-d'),

        //     'celular' => $this->faker->phoneNumber,
        //     'direccion' => $this->faker->city,
        //     'estado' => "1",
        //     'ubigeo_id' => "090101",
        //     'genre_id' => '1',
        //     // 'usertype_id' => $this->faker->randomElement(["1", "2", "3", "4", "5", "6", "7"])
        //     'usertype_id' => "1"
        // ];
    }
}
