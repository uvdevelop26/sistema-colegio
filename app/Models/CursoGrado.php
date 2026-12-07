<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CursoGrado extends Model
{
    use HasFactory;

    protected $table = 'curso_grados';

    protected $fillable = [
        'nombre',
        'turno',
        'descripcion',
        'slug',
        'nivele_id',
        'profesore_id'
    ];

    public function nivele()
    {
        return $this->belongsTo(Nivele::class, 'nivele_id');
    }
    public function profesore()
    {
        return $this->belongsTo(Profesore::class, 'profesore_id');
    }

    public function matriculaciones()
    {
        return $this->hasMany(Matriculacione::class, 'curso_materia_id');
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%")
                    ->orWhereHas('nivele', function ($query) use ($search) {
                        $query->where('nombre', 'like', "%{$search}%");
                    })
                    ->orWhereHas('profesore.persona', function ($query) use ($search) {
                        $query->where('nombre', 'like', "%{$search}%")
                            ->orWhere('apellido', 'like', "%{$search}%")
                            ->orWhere('numero_documento', 'like', "%{$search}%");
                    });
            });
        });
    }
}
