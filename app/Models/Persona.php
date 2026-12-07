<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Sexo;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';



    protected $fillable = [
        'nombre',
        'apellido',
        'sexo',
        'tipo_documento',
        'numero_documento',
        'fecha_nacimiento',
        'correo',
        'telefono',
        'direccion',
        'ciudade_id'
    ];

    protected $casts = [
        'sexo' => Sexo::class,
    ];

    public function ciudade()
    {
        return $this->belongsTo(Ciudade::class, 'ciudade_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'persona_id');
    }

    public function administradores()
    {
        return $this->hasMany(Administradore::class, 'persona_id');
    }
    public function profesores()
    {
        return $this->hasMany(Profesore::class, 'persona_id');
    }
    public function cajeros()
    {
        return $this->hasMany(Cajero::class, 'persona_id');
    }
    public function padres()
    {
        return $this->hasMany(Padre::class, 'persona_id');
    }

    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'persona_id');

    }
}
