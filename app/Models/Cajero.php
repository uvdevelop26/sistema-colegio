<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cajero extends Model
{
    use HasFactory;

    protected $table = 'cajeros';

    protected $fillable = [
        'fecha_contratacion',
        'turno',
        'observacion',
        'persona_id'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function cajas()
    {
        return $this->hasMany(Caja::class, 'cajero_id');
    }
}
