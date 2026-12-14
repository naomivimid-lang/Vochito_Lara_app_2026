<?php

namespace Database\Seeders;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    // Los datos de ejemplo no son cambios hechos por un usuario: no se registran en el historial.
    use WithoutModelEvents;

    /**
     * Crea los productos del catálogo de tiendas locales y un pedido para cada uno.
     */
    public function run(): void
    {
        $productos = [
            ['Pan artesanal', 80, 'Pan de horno de leña hecho cada mañana. Panadería La Espiga.'],
            ['Tortillas de maíz (1 kg)', 28, 'Maíz nixtamalizado de la región. Tortillería Doña Lupe.'],
            ['Miel de abeja (500 g)', 120, 'Miel pura de productores locales. Apiarios Sierra Verde.'],
            ['Jitomate (1 kg)', 32, 'Cosechado en huertos de la comunidad. Verduras Hernández.'],
            ['Naranja (costal 5 kg)', 95, 'Naranja dulce para jugo. Frutería Don Chuy.'],
            ['Aguacate (1 kg)', 70, 'Aguacate hass de temporada. Frutería Don Chuy.'],
            ['Canasta de palma', 150, 'Tejida a mano por artesanas locales. Artesanías Raíces.'],
            ['Jarro de barro', 65, 'Barro natural, ideal para café de olla. Alfarería El Comal.'],
            ['Huacal de madera', 110, 'Para transportar o exhibir mercancía. Carpintería San José.'],
            ['Jabón de avena', 45, 'Jabón artesanal sin químicos agresivos. Cooperativa Sierra Verde.'],
        ];

        $clientes = [
            'María López', 'José Hernández', 'Guadalupe Martínez', 'Juan Pérez', 'Ana Sánchez',
            'Luis Ramírez', 'Rosa Flores', 'Carlos Torres', 'Elena Gómez', 'Miguel Díaz',
        ];

        // Cada usuario solo ve sus pedidos: se reparten entre el administrador y el cliente de prueba
        $duenos = User::whereIn('email', ['admin@bochito.test', 'cliente@bochito.test'])
            ->orderByDesc('is_admin')
            ->pluck('id')
            ->all();

        // Sin Faker (es dependencia de desarrollo y no se instala en producción).
        // firstOrCreate permite correr el seeder en cada despliegue sin duplicar datos.
        foreach ($productos as $i => [$nombre, $precio, $descripcion]) {
            $producto = Producto::firstOrCreate(['nombre' => $nombre], [
                'descripcion' => $descripcion,
                'precio'      => $precio,
                'stock'       => random_int(5, 40),
                'activo'      => true,
            ]);

            if (! $producto->wasRecentlyCreated) {
                continue;
            }

            Pedido::forceCreate([
                'user_id'     => $duenos ? $duenos[$i % count($duenos)] : null,
                'cliente'     => $clientes[$i],
                'producto_id' => $producto->id,
                'cantidad'    => random_int(1, 5),
                'entrega'     => now()->addDays(random_int(1, 10))->setTime(random_int(9, 18), 0),
                'estatus'     => Pedido::ESTATUS[array_rand(Pedido::ESTATUS)],
            ]);
        }
    }
}
