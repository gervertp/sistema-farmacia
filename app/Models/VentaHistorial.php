<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaHistorial extends Model
{
    protected $fillable = [
        'venta_id',
        'cliente_nombre',
        'cliente_documento',
        'cliente_email',
        'cliente_celular',
        'sucursal_nombre',
        'usuario_nombre',
        'fecha_venta',
        'total_venta',
        'estado',
        'tipo_pago',
        'notas',
        'detalles',
    ];

    protected function casts(): array
    {
        return [
            'fecha_venta' => 'datetime',
            'total_venta' => 'decimal:2',
            'detalles' => 'array',
        ];
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
}
