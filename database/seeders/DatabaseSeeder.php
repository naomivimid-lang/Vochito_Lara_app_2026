<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuarios de prueba para la demostración (contraseña de ejemplo, no usar en producción).
        // Sin factory: las factories usan Faker, que no se instala en producción.
        // Se crean primero porque los pedidos y solicitudes de ejemplo necesitan un dueño.
        $usuarios = [
            ['name' => 'Administrador Bochito', 'email' => 'admin@bochito.test', 'is_admin' => true],
            ['name' => 'Cliente de prueba', 'email' => 'cliente@bochito.test', 'is_admin' => false],
        ];

        foreach ($usuarios as $u) {
            if (! User::where('email', $u['email'])->exists()) {
                User::forceCreate($u + ['password' => 'bochito2026', 'email_verified_at' => now()]);
            }
        }

        $this->call([
            ProductoSeeder::class,
            SolicitudSeeder::class,
        ]);
    }
}
