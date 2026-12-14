<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolicitudesSeguridadTest extends TestCase
{
    use RefreshDatabase;

    // Crea un pedido perteneciente a un usuario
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

    // Crea una solicitud perteneciente a un usuario
    private function crearSolicitud(User $usuario): Solicitud
    {
        $pedido = $this->crearPedido($usuario);

        return Solicitud::create([
            'user_id' => $usuario->id,
            'pedido_id' => $pedido->id,
            'tipo' => 'modificacion',
            'po' => 'PO-' . $pedido->id,
            'email' => $usuario->email,
            'motivo' => 'Cambio de pedido',
            'comentarios' => 'Solicitud de prueba',
            'estado' => 'Pendiente',
        ]);
    }

    public function test_usuario_solamente_consulta_sus_solicitudes(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $propia = $this->crearSolicitud($usuario1);
        $ajena = $this->crearSolicitud($usuario2);

        $this->actingAs($usuario1);

        $this->getJson('/solicitudes')
            ->assertOk()
            ->assertJsonCount(1, 'solicitudes')
            ->assertJsonFragment(['id' => $propia->id])
            ->assertJsonMissing(['id' => $ajena->id]);
    }

    public function test_usuario_no_puede_consultar_solicitud_ajena(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $ajena = $this->crearSolicitud($usuario2);

        $this->actingAs($usuario1)
            ->getJson("/solicitudes/{$ajena->id}")
            ->assertNotFound();
    }

    public function test_usuario_no_puede_eliminar_solicitud_ajena(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $ajena = $this->crearSolicitud($usuario2);

        $this->actingAs($usuario1)
            ->deleteJson("/solicitudes/{$ajena->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('solicitudes', [
            'id' => $ajena->id,
        ]);
    }

    public function test_usuario_normal_no_puede_actualizar_estado(): void
    {
        $usuario = User::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);

        $this->actingAs($usuario)
            ->patchJson("/solicitudes/{$solicitud->id}/estado", [
                'estado' => 'Aprobada',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('solicitudes', [
            'id' => $solicitud->id,
            'estado' => 'Pendiente',
        ]);
    }

    public function test_administrador_puede_consultar_y_actualizar_solicitudes(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $solicitud1 = $this->crearSolicitud($usuario1);
        $solicitud2 = $this->crearSolicitud($usuario2);

        $administrador = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($administrador);

        $this->getJson('/solicitudes')
            ->assertOk()
            ->assertJsonCount(2, 'solicitudes');

        $this->patchJson("/solicitudes/{$solicitud1->id}/estado", [
            'estado' => 'Aprobada',
            'respuesta_admin' => 'Solicitud aprobada',
        ])->assertOk();

        $this->assertDatabaseHas('solicitudes', [
            'id' => $solicitud1->id,
            'estado' => 'Aprobada',
        ]);

        $this->assertDatabaseHas('solicitudes', [
            'id' => $solicitud2->id,
            'estado' => 'Pendiente',
        ]);
    }
}
