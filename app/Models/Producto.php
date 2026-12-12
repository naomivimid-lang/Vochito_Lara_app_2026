<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock', 'activo'];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    /** Registra en producto_cambios cada alta, edición y baja (se muestra en /historial). */
    protected static function booted(): void
    {
        static::created(fn (Producto $p) => ProductoCambio::create([
            'producto' => $p->nombre,
            'accion'   => 'creado',
            'detalle'  => "Precio: \${$p->precio} · Stock: {$p->stock}",
        ]));

        static::updated(function (Producto $p) {
            $texto = fn ($v) => is_bool($v) ? ($v ? 'Sí' : 'No') : ($v ?? '—');
            $cambios = collect($p->getChanges())->except('updated_at')
                ->map(fn ($nuevo, $campo) => "{$campo}: {$texto($p->getOriginal($campo))} → {$texto($p->getAttribute($campo))}");

            if ($cambios->isNotEmpty()) {
                ProductoCambio::create(['producto' => $p->nombre, 'accion' => 'editado', 'detalle' => $cambios->implode(' · ')]);
            }
        });

        static::deleted(fn (Producto $p) => ProductoCambio::create(['producto' => $p->nombre, 'accion' => 'eliminado']));
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
