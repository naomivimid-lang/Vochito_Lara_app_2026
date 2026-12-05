<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sin llave foránea: el registro debe seguir existiendo después de eliminar el producto.
        Schema::create('producto_cambios', function (Blueprint $table) {
            $table->id();
            $table->string('producto', 120);
            $table->string('accion', 20); // creado | editado | eliminado
            $table->text('detalle')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_cambios');
    }
};
