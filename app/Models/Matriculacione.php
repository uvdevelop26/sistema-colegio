<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matriculacione extends Model
{
    use HasFactory;

    protected $table = 'matriculaciones';

    protected $fillable = [
        'anio_lectivo',
        'fecha_matricula',
        'monto_matricula',
        'estado_pago',
        'observacion',
        'alumno_id',
        'padre_id',
        'curso_grado_id'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function padre()
    {
        return $this->belongsTo(Padre::class, 'padre_id');
    }

    public function curso_grado()
    {
        return $this->belongsTo(CursoGrado::class, 'curso_grado_id');
    }

    public function cuotas()
    {
        return $this->hasMany(Cuota::class, 'matriculacione_id');
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'matriculacione_id');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'matriculacione_id');
    }
}
