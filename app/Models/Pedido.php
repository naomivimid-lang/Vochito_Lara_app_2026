<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    public const ESTATUS = [
        'Orden recibida',
        'En fabricación',
        'Control de calidad',
        'Empaquetado',
        'En tránsito'
    ];

    public const COLOR_ESTATUS = [
        'Orden recibida' => 'secondary',
        'En fabricación' => 'warning',
        'Control de calidad' => 'info',
        'Empaquetado' => 'primary',
        'En tránsito' => 'success',
        'Cancelado' => 'danger',
    ];

    protected $fillable = [
        'cliente',
        'producto_id',
        'cantidad',
        'entrega',
        'estatus'
    ];

    protected $casts = [
        'entrega' => 'datetime'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class, 'pedido_id');
    }

    // Usuario propietario del pedido
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function buscarPorPo(string $po, int $userId): ?self
    {
        if (preg_match('/(\d{1,6})$/', trim($po), $matches)) {
            $id = (int) $matches[1];

            if ($id > 0) {
                return self::where('user_id', $userId)->find($id);
            }
        }

        return null;
    }
}
