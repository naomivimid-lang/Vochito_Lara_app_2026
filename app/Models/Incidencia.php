<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incidencia extends Model
{
    protected $fillable = [
        'user_id',
        'orden_compra',
        'tipo_incidencia',
        'causa',
        'nueva_fecha_estimada'
    ];

    protected $casts = [
        'nueva_fecha_estimada' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
