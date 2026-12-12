<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

// DatabaseTransactions (no RefreshDatabase): phpunit.xml usa la base real de Postgres y no se debe borrar.
class ProductoFormTest extends TestCase
{
    use DatabaseTransactions;

    public function test_switch_activo_apagado_se_conserva_tras_un_error(): void
    {
        $this->actingAs(User::factory()->create());
        $p = Producto::create(['nombre' => 'Prueba switch', 'precio' => 5, 'stock' => 1, 'activo' => true]);
        $checked = '/id="activo"[^>]*checked/';

        // Crear: el usuario apaga el switch y se equivoca en el precio
        $this->from('/productos/create')->post('/productos', ['nombre' => 'X', 'precio' => -1, 'stock' => 1, 'activo' => '0']);
        $this->assertDoesNotMatchRegularExpression($checked, $this->get('/productos/create')->getContent());

        // Editar: igual, aunque el producto guardado esté activo
        $this->from("/productos/{$p->id}/edit")->put("/productos/{$p->id}", ['nombre' => 'Prueba switch', 'precio' => -1, 'stock' => 1, 'activo' => '0']);
        $this->assertDoesNotMatchRegularExpression($checked, $this->get("/productos/{$p->id}/edit")->getContent());

        // Guardar apagado y encendido sigue funcionando
        $this->put("/productos/{$p->id}", ['nombre' => 'Prueba switch', 'precio' => 5, 'stock' => 1, 'activo' => '0']);
        $this->assertFalse($p->refresh()->activo);
        $this->put("/productos/{$p->id}", ['nombre' => 'Prueba switch', 'precio' => 5, 'stock' => 1, 'activo' => '1']);
        $this->assertTrue($p->refresh()->activo);
    }
}
