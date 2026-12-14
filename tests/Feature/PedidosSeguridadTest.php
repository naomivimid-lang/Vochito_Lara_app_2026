<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidosSeguridadTest extends TestCase
{
    use RefreshDatabase;

    private function crearPedido(User $usuario): Pedido
    {
        $producto = Producto::factory()->create();

        return $usuario->pedidos()->create([
            'cliente' => 'Cliente de prueba',
            'producto_id' => $producto->id,
            'cantidad' => 2,
            'entrega' => now()->addDays(5),
            'estatus' => 'Orden recibida',
        ]);
    }

    private function datosActualizacion(Pedido $pedido): array
    {
        return [
            'cliente' => 'Cliente actualizado',
            'producto_id' => $pedido->producto_id,
            'cantidad' => 5,
            'entrega' => now()->addDays(10)->format('Y-m-d H:i:s'),
            'estatus' => 'Orden recibida',
        ];
    }

    public function test_usuario_solamente_consulta_sus_pedidos(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $propio = $this->crearPedido($usuario1);
        $ajeno = $this->crearPedido($usuario2);

        $this->actingAs($usuario1)
            ->get('/pedidos')
            ->assertOk()
            ->assertSee('Cliente de prueba');

        $this->assertDatabaseHas('pedidos', [
            'id' => $propio->id,
            'user_id' => $usuario1->id,
        ]);

        $this->assertDatabaseHas('pedidos', [
            'id' => $ajeno->id,
            'user_id' => $usuario2->id,
        ]);
    }

    public function test_usuario_no_puede_abrir_edicion_de_pedido_ajeno(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $ajeno = $this->crearPedido($usuario2);

        $this->actingAs($usuario1)
            ->get("/pedidos/{$ajeno->id}/edit")
            ->assertNotFound();
    }

    public function test_usuario_no_puede_actualizar_pedido_ajeno(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $ajeno = $this->crearPedido($usuario2);

        $this->actingAs($usuario1)
            ->put("/pedidos/{$ajeno->id}", $this->datosActualizacion($ajeno))
            ->assertNotFound();

        $this->assertDatabaseHas('pedidos', [
            'id' => $ajeno->id,
            'cliente' => 'Cliente de prueba',
            'user_id' => $usuario2->id,
        ]);
    }

    public function test_usuario_no_puede_eliminar_pedido_ajeno(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $ajeno = $this->crearPedido($usuario2);

        $this->actingAs($usuario1)
            ->delete("/pedidos/{$ajeno->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('pedidos', [
            'id' => $ajeno->id,
            'user_id' => $usuario2->id,
        ]);
    }

    public function test_usuario_no_puede_cambiar_estatus_de_pedido_ajeno(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $ajeno = $this->crearPedido($usuario2);

        $this->actingAs($usuario1)
            ->patch("/pedidos/{$ajeno->id}/estatus", [
                'estatus' => 'En tránsito',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('pedidos', [
            'id' => $ajeno->id,
            'estatus' => 'Orden recibida',
        ]);
    }

    public function test_usuario_puede_actualizar_su_propio_pedido(): void
    {
        $usuario = User::factory()->create();
        $pedido = $this->crearPedido($usuario);

        $this->actingAs($usuario)
            ->put("/pedidos/{$pedido->id}", $this->datosActualizacion($pedido))
            ->assertRedirect(route('pedidos.index'));

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'cliente' => 'Cliente actualizado',
            'user_id' => $usuario->id,
        ]);
    }
}
