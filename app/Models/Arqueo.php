<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arqueo extends Model
{
    protected $fillable = [
        'caja_id',
        'usuario_id',
        'sucursal_id',
        'fecha_apertura',
        'fecha_cierre',
        'monto_inicial',
        'total_ingresos',
        'total_egresos',
        'monto_contado',
        'diferencia',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
        ];
    }

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function detalles()
    {
        return $this->hasMany(ArqueoDetalle::class);
    }
}
