<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Padre extends Model
{
    use HasFactory;

    protected $table = 'padres';

    protected $fillable = [
        'parentesco',
        'observacion',
        'persona_id'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function matriculaciones()
    {
        return $this->hasMany(Matriculacione::class, 'padre_id');
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'padre_id');
    }
}
