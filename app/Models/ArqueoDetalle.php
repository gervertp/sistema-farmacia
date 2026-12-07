<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArqueoDetalle extends Model
{
    protected $fillable = [
        'arqueo_id',
        'tipo',
        'concepto',
        'monto',
        'referencia',
    ];

    public function arqueo()
    {
        return $this->belongsTo(Arqueo::class);
    }
}
