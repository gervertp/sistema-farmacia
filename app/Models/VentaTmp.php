<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaTmp extends Model
{
    protected $fillable = [
        'usuario_id',
        'inventario_id',
        'cantidad',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }
}
