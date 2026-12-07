<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nivele extends Model
{
    use HasFactory;

    protected $table = 'niveles';

    protected $fillable = [
        'nombre',
        'descripcion',
        'slug',
        'institucione_id'
    ];

    public function institucione()
    {
        return $this->belongsTo(Institucione::class, 'institucione_id');
    }

    public function curso_materias()
    {
        return $this->hasMany(CursoGrado::class, 'nivele_id');
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%")
                ->orWhereHas('institucione', function ($query) use ($search) {
                    $query->where('nombre', 'like', "%{$search}%");
                        /* ->orWhere('apellido', 'like', "%{$search}%")
                        ->orWhere('numero_documento', 'like', "%{$search}%"); */
                });
            });
        });
    }
}
