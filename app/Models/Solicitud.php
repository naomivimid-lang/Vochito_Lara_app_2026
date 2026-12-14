<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';

    public const TIPOS = ['cancelacion', 'modificacion'];

    public const ESTADOS = ['Pendiente', 'Aprobada', 'Rechazada'];

    public const COLOR_ESTADOS = [
        'Pendiente' => 'warning',
        'Aprobada' => 'success',
        'Rechazada' => 'danger',
    ];

    protected $fillable = [
        'user_id',
        'pedido_id',
        'tipo',
        'po',
        'email',
        'motivo',
        'comentarios',
        'estado',
        'respuesta_admin',
        'fecha_resolucion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_resolucion' => 'datetime',
        ];
    }

    // Relación con el usuario que creó la solicitud
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con el pedido correspondiente
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}
