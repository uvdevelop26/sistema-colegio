<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'fecha_hora',
        'presente',
        'observacion',
        'matriculacione_id',
        'profesore_id'
    ];

    public function matriculacione()
    {
        return $this->belongsTo(Matriculacione::class, 'matriculacione_id');
    }

    public function profesore()
    {
        return $this->belongsTo(Profesore::class, 'profesore_id');
    }
}
