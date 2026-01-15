<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Module::factory(5)->create();           // modulos

        \App\Models\Role::factory(4)->create();             // roles
        
        \App\Models\Permission::factory(20)->create();      // permisos

        \App\Models\Ubigeo::factory(1838)->create();        // ubigeos
        
        \App\Models\Contact::factory(4)->create();          // contactos

        \App\Models\User::factory(1)->create();             // usuarios
        
        \App\Models\Customer::factory(2)->create();         // clientes
        
        \App\Models\Currency::factory(2)->create();         // monedas
        
        \App\Models\PaymentTag::factory(4)->create();       // Categorias de pago

        \App\Models\PaymentType::factory(5)->create();      // modulos

        // Investigations
        \App\Models\Career::factory(5)->create();
        \App\Models\Degree::factory(6)->create();
        \App\Models\InstitutionType::factory(3)->create();
        \App\Models\Institution::factory(2)->create();
        \App\Models\InvestigationType::factory(5)->create();
        \App\Models\ContactMean::factory(8)->create();
        \App\Models\ServiceStatus::factory(3)->create();

        \App\Models\Service::factory(4)->create();
        \App\Models\Investigation::factory(2)->create();
        \App\Models\Project::factory(2)->create();
    }
}
