<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    use HasFactory;

    protected $table = 'cuotas';

    protected $fillable = [
        'mes',
        'monto',
        'fecha_vencimiento',
        'estado',
        'matriculacione_id'
    ];

    public function matriculacione()
    {
        return $this->belongsTo(Matriculacione::class, 'matriculacione_id');
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'cuota_id');
    }
}
