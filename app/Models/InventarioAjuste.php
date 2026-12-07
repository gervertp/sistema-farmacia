<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioAjuste extends Model
{
    protected $table = 'inventario_ajustes';

    protected $fillable = [
        'inventario_id',
        'usuario_id',
        'tipo',
        'cantidad',
        'motivo',
        'stock_anterior',
        'stock_posterior',
    ];

    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
