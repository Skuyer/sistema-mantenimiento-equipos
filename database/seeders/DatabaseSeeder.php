<?php

namespace Database\Seeders;

use App\Models\TipoMantenimiento;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Administrador',
            'username' => 'admin',
            'email' => 'admin@institucion.mx',
            'password' => Hash::make(env('ADMIN_PASSWORD', 'cambiar-al-primer-ingreso')),
            'is_admin' => true,
        ]);
    foreach (['Limpieza', 'Reemplazo de piezas', 'Soldadura / resoldado'] as $tipo) {
    TipoMantenimiento::create(['nombre' => $tipo]);
        }
    }
}
