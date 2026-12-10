<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesore extends Model
{
    use HasFactory;

    protected $table = 'profesores';

    protected $fillable = [
        'fecha_contratacion',
        'formacion_academica',
        'especialidad',
        'observacion',
        'persona_id'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function curso_materias()
    {
        return $this->hasMany(CursoGrado::class, 'profesore_id');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'profesore_id');
    }
}
