<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Incidencia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncidenciasSeguridadTest extends TestCase
{
    use RefreshDatabase;

    // Crear una incidencia para las pruebas
    private function crearIncidencia(User $usuario, string $causa): Incidencia
    {
        return Incidencia::create([
            'user_id' => $usuario->id,
            'orden_compra' => 'PO-2026-0001',
            'tipo_incidencia' => 'Retraso',
            'causa' => $causa,
            'nueva_fecha_estimada' => now()->addDays(5),
        ]);
    }

    // Un usuario solamente consulta sus incidencias
    public function test_usuario_solamente_consulta_sus_incidencias(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $this->crearIncidencia($usuario1, 'Retraso del usuario propio');
        $this->crearIncidencia($usuario2, 'Retraso del usuario ajeno');

        $this->actingAs($usuario1)
            ->get('/incidencias')
            ->assertOk()
            ->assertSee('Retraso del usuario propio')
            ->assertDontSee('Retraso del usuario ajeno');
    }

    // Un usuario no puede modificar incidencias ajenas
    public function test_usuario_no_puede_actualizar_incidencia_ajena(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $incidencia = $this->crearIncidencia(
            $usuario2,
            'Incidencia de otro usuario'
        );

        $this->actingAs($usuario1)
            ->put('/incidencias/' . $incidencia->id, [
                'orden_compra' => 'PO-2026-0002',
                'tipo_incidencia' => 'Retraso',
                'causa' => 'Intento de modificar incidencia',
                'nueva_fecha_estimada' => now()->addDays(10)->format('Y-m-d H:i:s'),
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('incidencias', [
            'id' => $incidencia->id,
            'causa' => 'Incidencia de otro usuario',
        ]);
    }

    // Un usuario no puede eliminar incidencias ajenas
    public function test_usuario_no_puede_eliminar_incidencia_ajena(): void
    {
        $usuario1 = User::factory()->create();
        $usuario2 = User::factory()->create();

        $incidencia = $this->crearIncidencia(
            $usuario2,
            'Incidencia protegida'
        );

        $this->actingAs($usuario1)
            ->delete('/incidencias/' . $incidencia->id)
            ->assertNotFound();

        $this->assertDatabaseHas('incidencias', [
            'id' => $incidencia->id,
        ]);
    }

    // Al registrar una incidencia se guarda el usuario autenticado
    public function test_usuario_puede_registrar_su_propia_incidencia(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)
            ->post('/incidencias', [
                'orden_compra' => 'PO-2026-0003',
                'tipo_incidencia' => 'Retraso',
                'causa' => 'Retraso en la entrega del pedido',
                'nueva_fecha_estimada' => now()->addDays(8)->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('vochito.incidencias'));

        $this->assertDatabaseHas('incidencias', [
            'user_id' => $usuario->id,
            'orden_compra' => 'PO-2026-0003',
            'causa' => 'Retraso en la entrega del pedido',
        ]);
    }

    // Un usuario puede actualizar sus propias incidencias
    public function test_usuario_puede_actualizar_su_propia_incidencia(): void
    {
        $usuario = User::factory()->create();

        $incidencia = $this->crearIncidencia(
            $usuario,
            'Causa original de la incidencia'
        );

        $this->actingAs($usuario)
            ->put('/incidencias/' . $incidencia->id, [
                'orden_compra' => 'PO-2026-0004',
                'tipo_incidencia' => 'Falta de materia prima',
                'causa' => 'Falta de material para fabricar',
                'nueva_fecha_estimada' => now()->addDays(12)->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('vochito.incidencias'));

        $this->assertDatabaseHas('incidencias', [
            'id' => $incidencia->id,
            'user_id' => $usuario->id,
            'causa' => 'Falta de material para fabricar',
        ]);
    }

    // El administrador puede consultar y actualizar todas las incidencias
    public function test_administrador_puede_consultar_y_actualizar_todas_las_incidencias(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $usuario = User::factory()->create();

        $incidencia = $this->crearIncidencia(
            $usuario,
            'Incidencia de otro usuario'
        );

        $this->actingAs($admin)
            ->get('/incidencias')
            ->assertOk()
            ->assertSee('Incidencia de otro usuario');

        $this->actingAs($admin)
            ->put('/incidencias/' . $incidencia->id, [
                'orden_compra' => 'PO-2026-0005',
                'tipo_incidencia' => 'Retraso',
                'causa' => 'Administrador actualizo la incidencia',
                'nueva_fecha_estimada' => now()->addDays(15)->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('vochito.incidencias'));

        $this->assertDatabaseHas('incidencias', [
            'id' => $incidencia->id,
            'causa' => 'Administrador actualizo la incidencia',
        ]);
    }
}
