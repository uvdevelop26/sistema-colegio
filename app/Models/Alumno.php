<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'persona_id'
    ];


    public function persona ()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function matriculaciones()
    {
        return $this->hasMany(Matriculacione::class, 'alumno_id');
    }
}
