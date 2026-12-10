<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cobro extends Model
{
    use HasFactory;

    protected $table = 'cobros';

    protected $fillable = [
        'numero_recibo',
        'fecha_pago',
        'metodo_pago',
        'monto_pagado',
        'cuota_id',
        'matriculacione_id',
        'padre_id',
        'caja_id'
    ];

    public function cuota()
    {
        return $this->belongsTo(Cuota::class, 'cuota_id');
    }

    public function matriculacione()
    {
        return $this->belongsTo(Matriculacione::class, 'matriculacione_id');
    }

    public function padre()
    {
        return $this->belongsTo(Padre::class, 'padre_id');
    }
    
    public function caja()
    {
        return $this->belongsTo(Caja::class, 'caja_id');
    }
}
