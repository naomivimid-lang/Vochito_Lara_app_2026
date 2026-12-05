<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\ProductoCambio;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

// DatabaseTransactions (no RefreshDatabase): phpunit.xml usa la base real de Postgres y no se debe borrar.
class ProductoCambiosTest extends TestCase
{
    use DatabaseTransactions;

    public function test_crear_editar_y_eliminar_quedan_en_el_historial(): void
    {
        $this->actingAs(User::factory()->create()); // productos e historial requieren sesión

        $this->post('/productos', ['nombre' => 'Prueba historial', 'precio' => 10, 'stock' => 5, 'activo' => 1])->assertRedirect();
        $producto = Producto::where('nombre', 'Prueba historial')->firstOrFail();

        $this->put("/productos/{$producto->id}", ['nombre' => 'Prueba historial', 'precio' => 12, 'stock' => 5])->assertRedirect();
        $this->delete("/productos/{$producto->id}")->assertRedirect();

        $cambios = ProductoCambio::where('producto', 'Prueba historial')->orderBy('id')->get();
        $this->assertSame(['creado', 'editado', 'eliminado'], $cambios->pluck('accion')->all());
        $this->assertStringContainsString('precio: 10.00 → 12.00', $cambios[1]->detalle);
        $this->assertStringContainsString('activo: Sí → No', $cambios[1]->detalle);

        $this->get('/historial')->assertOk()->assertSee('Cambios en productos')->assertSee('Prueba historial');
    }
}
