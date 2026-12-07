<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioTraslado extends Model
{
    protected $fillable = [
        'inventario_origen_id',
        'inventario_destino_id',
        'usuario_id',
        'usuario_receptor_id',
        'sucursal_origen_id',
        'sucursal_destino_id',
        'cantidad',
        'motivo',
        'estado',
        'fecha_traslado',
        'fecha_recepcion',
    ];

    protected $casts = [
        'fecha_traslado' => 'datetime',
        'fecha_recepcion' => 'datetime',
    ];

    public function inventarioOrigen()
    {
        return $this->belongsTo(Inventario::class, 'inventario_origen_id');
    }

    public function inventarioDestino()
    {
        return $this->belongsTo(Inventario::class, 'inventario_destino_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function usuarioReceptor()
    {
        return $this->belongsTo(User::class, 'usuario_receptor_id');
    }

    public function sucursalOrigen()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_origen_id');
    }

    public function sucursalDestino()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_destino_id');
    }
}
