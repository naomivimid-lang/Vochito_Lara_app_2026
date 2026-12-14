<?php

namespace Tests\Feature;

use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificacionesSeguridadTest extends TestCase
{
    use RefreshDatabase;

    // Crear una notificación de prueba
    private function crearNotificacion(User $usuario, string $titulo): Notificacion
    {
        return Notificacion::create([
            'user_id' => $usuario->id,
            'orden_compra' => 'PO-2026-0001',
            'titulo' => $titulo,
            'mensaje' => 'Mensaje de prueba para la notificación.',
            'tipo' => 'Entrega',
            'leida' => false,
        ]);
    }

    // 1. El usuario solamente consulta sus notificaciones
    public function test_usuario_solamente_consulta_sus_notificaciones(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        $this->crearNotificacion($usuario, 'Notificación propia');
        $this->crearNotificacion($otroUsuario, 'Notificación ajena');

        $respuesta = $this->actingAs($usuario)
            ->get(route('vochito.notificaciones'));

        $respuesta->assertOk();
        $respuesta->assertSee('Notificación propia');
        $respuesta->assertDontSee('Notificación ajena');
    }

    // 2. El usuario no puede actualizar una notificación ajena
    public function test_usuario_no_puede_actualizar_notificacion_ajena(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        $notificacion = $this->crearNotificacion(
            $otroUsuario,
            'Notificación ajena'
        );

        $respuesta = $this->actingAs($usuario)
            ->put(route('notificaciones.update', $notificacion->id), [
                'orden_compra' => 'PO-2026-0001',
                'titulo' => 'Título modificado',
                'mensaje' => 'Mensaje actualizado correctamente.',
                'tipo' => 'Entrega',
                'leida' => true,
            ]);

        $respuesta->assertNotFound();

        $this->assertDatabaseHas('notificaciones', [
            'id' => $notificacion->id,
            'titulo' => 'Notificación ajena',
        ]);
    }

    // 3. El usuario no puede eliminar una notificación ajena
    public function test_usuario_no_puede_eliminar_notificacion_ajena(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        $notificacion = $this->crearNotificacion(
            $otroUsuario,
            'Notificación ajena'
        );

        $respuesta = $this->actingAs($usuario)
            ->delete(route('notificaciones.destroy', $notificacion->id));

        $respuesta->assertNotFound();

        $this->assertDatabaseHas('notificaciones', [
            'id' => $notificacion->id,
        ]);
    }

    // 4. El usuario puede registrar sus propias notificaciones
    public function test_usuario_puede_registrar_su_propia_notificacion(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)
            ->post(route('notificaciones.store'), [
                'orden_compra' => 'PO-2026-0001',
                'titulo' => 'Nueva notificación',
                'mensaje' => 'Esta es una notificación de prueba.',
                'tipo' => 'Entrega',
            ]);

        $respuesta->assertRedirect(route('vochito.notificaciones'));

        $this->assertDatabaseHas('notificaciones', [
            'user_id' => $usuario->id,
            'titulo' => 'Nueva notificación',
        ]);
    }

    // 5. El usuario puede actualizar su propia notificación
    public function test_usuario_puede_actualizar_su_propia_notificacion(): void
    {
        $usuario = User::factory()->create();

        $notificacion = $this->crearNotificacion(
            $usuario,
            'Título anterior'
        );

        $respuesta = $this->actingAs($usuario)
            ->put(route('notificaciones.update', $notificacion->id), [
                'orden_compra' => 'PO-2026-0001',
                'titulo' => 'Título actualizado',
                'mensaje' => 'El mensaje fue actualizado correctamente.',
                'tipo' => 'Incidencia',
                'leida' => true,
            ]);

        $respuesta->assertRedirect(route('vochito.notificaciones'));

        $this->assertDatabaseHas('notificaciones', [
            'id' => $notificacion->id,
            'user_id' => $usuario->id,
            'titulo' => 'Título actualizado',
            'leida' => true,
        ]);
    }

    // 6. El administrador puede consultar y actualizar todas
    public function test_administrador_puede_consultar_y_actualizar_todas_las_notificaciones(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $usuario = User::factory()->create();

        $notificacion = $this->crearNotificacion(
            $usuario,
            'Notificación de otro usuario'
        );

        $respuesta = $this->actingAs($admin)
            ->get(route('vochito.notificaciones'));

        $respuesta->assertOk();
        $respuesta->assertSee('Notificación de otro usuario');

        $respuesta = $this->actingAs($admin)
            ->put(route('notificaciones.update', $notificacion->id), [
                'orden_compra' => 'PO-2026-0001',
                'titulo' => 'Notificación modificada por admin',
                'mensaje' => 'El administrador actualizó esta notificación.',
                'tipo' => 'Cambio de estatus',
                'leida' => true,
            ]);

        $respuesta->assertRedirect(route('vochito.notificaciones'));

        $this->assertDatabaseHas('notificaciones', [
            'id' => $notificacion->id,
            'titulo' => 'Notificación modificada por admin',
        ]);
    }
}
