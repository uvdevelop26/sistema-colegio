<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    use HasFactory;

    protected $table = 'cajas';

    protected $fillable = [
        'monto_inicial',
        'monto_final',
        'fecha_apertura',
        'fecha_cierre',
        'estado',
        'observacion',
        'cajero_id'
    ];

    public function cajero()
    {
        return $this->belongsTo(Cajero::class, 'cajero_id');
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'caja_id');
    }
}
