<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'sucursal_id',
        'cliente_id',
        'usuario_id',
        'fecha_venta',
        'total_venta',
        'estado',
        'tipo_pago',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'fecha_venta' => 'datetime',
            'total_venta' => 'decimal:2',
        ];
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function historial()
    {
        return $this->hasOne(VentaHistorial::class);
    }
}
