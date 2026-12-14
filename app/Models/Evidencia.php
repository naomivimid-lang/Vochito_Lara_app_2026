<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evidencia extends Model
{
    protected $fillable = [
        'user_id',
        'orden_compra',
        'recibe',
        'fecha_entrega',
        'foto',
        'comentarios'
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
