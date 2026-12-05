<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoCambio extends Model
{
    protected $fillable = ['producto', 'accion', 'detalle'];
}
