<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultasSeguridadTest extends TestCase
{
    use RefreshDatabase;

    private function crearPedido(User $usuario, string $cliente): Pedido
    {
        $producto = Producto::factory()->create();

        return $usuario->pedidos()->create([
            'cliente' => $cliente,
            'producto_id' => $producto->id,
            'cantidad' => 2,
            'entrega' => now()->addDays(5),
            'estatus' => 'Orden recibida',
        ]);
    }

    public function test_busquedas_solamente_muestra_pedidos_del_usuario(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $this->crearPedido($usuario1, 'Cliente propio');
        $this->crearPedido($usuario2, 'Cliente ajeno');

        $this->actingAs($usuario1)
            ->get('/busquedas')
            ->assertOk()
            ->assertSee('Cliente propio')
            ->assertDontSee('Cliente ajeno');
    }

    public function test_historial_solamente_muestra_pedidos_del_usuario(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $pedidoPropio = $this->crearPedido($usuario1, 'Cliente propio');
        $pedidoAjeno = $this->crearPedido($usuario2, 'Cliente ajeno');

        $this->actingAs($usuario1)
            ->get('/historial')
            ->assertOk()
            ->assertSee('PO-' . str_pad($pedidoPropio->id, 4, '0', STR_PAD_LEFT))
            ->assertDontSee('PO-' . str_pad($pedidoAjeno->id, 4, '0', STR_PAD_LEFT));
    }

    public function test_busqueda_por_estatus_respeta_al_usuario(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $this->crearPedido($usuario1, 'Cliente propio');
        $this->crearPedido($usuario2, 'Cliente ajeno');

        $this->actingAs($usuario1)
            ->get('/busquedas?estatus=Orden%20recibida')
            ->assertOk()
            ->assertSee('Cliente propio')
            ->assertDontSee('Cliente ajeno');
    }

    public function test_busqueda_por_po_no_muestra_pedidos_ajenos(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $this->crearPedido($usuario1, 'Cliente propio');
        $pedidoAjeno = $this->crearPedido($usuario2, 'Cliente ajeno');

        $this->actingAs($usuario1)
            ->get('/busquedas?po=' . $pedidoAjeno->id)
            ->assertOk()
            ->assertDontSee('PO-' . str_pad($pedidoAjeno->id, 4, '0', STR_PAD_LEFT));
    }
}
