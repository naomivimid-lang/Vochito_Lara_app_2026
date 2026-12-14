<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Evidencia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EvidenciasSeguridadTest extends TestCase
{
    use RefreshDatabase;

    private function crearEvidencia($usuario, $orden = 'PO-2026-0001')
    {
        return Evidencia::create([
            'user_id' => $usuario->id,
            'orden_compra' => $orden,
            'recibe' => 'Juan Perez',
            'fecha_entrega' => '2026-12-14 10:00:00',
            'foto' => 'evidencias/foto.jpg',
            'comentarios' => 'Entrega completa',
        ]);
    }

    public function test_usuario_solo_ve_sus_evidencias()
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        $propia = $this->crearEvidencia($usuario);
        $ajena = $this->crearEvidencia($otroUsuario, 'PO-2026-0002');

        $respuesta = $this->actingAs($usuario)
            ->get(route('vochito.evidencias'));

        $respuesta->assertOk();
        $respuesta->assertViewHas('evidencias', function ($evidencias) use ($propia, $ajena) {
            return $evidencias->contains('id', $propia->id)
                && !$evidencias->contains('id', $ajena->id);
        });
    }

    public function test_usuario_no_puede_actualizar_evidencia_de_otro()
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        $evidencia = $this->crearEvidencia($otroUsuario);

        $respuesta = $this->actingAs($usuario)->put(
            route('evidencias.update', $evidencia->id),
            [
                'orden_compra' => 'PO-2026-0003',
                'recibe' => 'Maria Lopez',
                'fecha_entrega' => '2026-12-15 10:00:00',
                'comentarios' => 'Modificacion no autorizada',
            ]
        );

        $respuesta->assertNotFound();

        $this->assertDatabaseHas('evidencias', [
            'id' => $evidencia->id,
            'orden_compra' => $evidencia->orden_compra,
        ]);
    }

    public function test_usuario_no_puede_eliminar_evidencia_de_otro()
    {
        Storage::fake('public');

        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        Storage::disk('public')->put('evidencias/foto.jpg', 'foto');

        $evidencia = $this->crearEvidencia($otroUsuario);

        $respuesta = $this->actingAs($usuario)
            ->delete(route('evidencias.destroy', $evidencia->id));

        $respuesta->assertNotFound();

        $this->assertDatabaseHas('evidencias', [
            'id' => $evidencia->id,
        ]);

        Storage::disk('public')->assertExists('evidencias/foto.jpg');
    }

    public function test_usuario_puede_registrar_su_propia_evidencia()
    {
        Storage::fake('public');

        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->post(
            route('evidencias.store'),
            [
                'orden_compra' => 'PO-2026-0004',
                'recibe' => 'Carlos Perez',
                'fecha_entrega' => '2026-12-15 10:00:00',
                'foto' => UploadedFile::fake()->create(
                    'evidencia.jpg',
                    100,
                    'image/jpeg'
),                'comentarios' => 'Entrega registrada',
            ]
        );

        $respuesta->assertRedirect(route('vochito.evidencias'));

        $this->assertDatabaseHas('evidencias', [
            'user_id' => $usuario->id,
            'orden_compra' => 'PO-2026-0004',
            'recibe' => 'Carlos Perez',
        ]);

        $evidencia = Evidencia::where('user_id', $usuario->id)->first();

        Storage::disk('public')->assertExists($evidencia->foto);
    }

    public function test_usuario_puede_actualizar_su_propia_evidencia()
    {
        $usuario = User::factory()->create();

        $evidencia = $this->crearEvidencia($usuario);

        $respuesta = $this->actingAs($usuario)->put(
            route('evidencias.update', $evidencia->id),
            [
                'orden_compra' => 'PO-2026-0005',
                'recibe' => 'Ana Garcia',
                'fecha_entrega' => '2026-12-16 10:00:00',
                'comentarios' => 'Evidencia actualizada',
            ]
        );

        $respuesta->assertRedirect(route('vochito.evidencias'));

        $this->assertDatabaseHas('evidencias', [
            'id' => $evidencia->id,
            'user_id' => $usuario->id,
            'orden_compra' => 'PO-2026-0005',
            'recibe' => 'Ana Garcia',
        ]);
    }

    public function test_administrador_puede_ver_y_actualizar_evidencias_de_todos()
    {
        $administrador = User::factory()->create();
        $administrador->forceFill(['is_admin' => true])->save();

        $usuario = User::factory()->create();

        $evidencia = $this->crearEvidencia($usuario);

        $respuesta = $this->actingAs($administrador)
            ->get(route('vochito.evidencias'));

        $respuesta->assertOk();
        $respuesta->assertViewHas('evidencias', function ($evidencias) use ($evidencia) {
            return $evidencias->contains('id', $evidencia->id);
        });

        $respuesta = $this->actingAs($administrador)->put(
            route('evidencias.update', $evidencia->id),
            [
                'orden_compra' => 'PO-2026-0006',
                'recibe' => 'Pedro Lopez',
                'fecha_entrega' => '2026-12-17 10:00:00',
                'comentarios' => 'Actualizada por administrador',
            ]
        );

        $respuesta->assertRedirect(route('vochito.evidencias'));

        $this->assertDatabaseHas('evidencias', [
            'id' => $evidencia->id,
            'orden_compra' => 'PO-2026-0006',
        ]);
    }
}
