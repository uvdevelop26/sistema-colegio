<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institucione extends Model
{
    use HasFactory;

    protected $table = 'instituciones';

    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'encargado',
        'direccion',
        'slug',
        'ciudade_id'
    ];

    public function ciudade()
    {
        return $this->belongsTo(Ciudade::class, 'ciudade_id');
    }

    public function niveles()
    {
        return $this->hasMany(Nivele::class, 'institucione_id');
    }

    public function actividades()
    {
        return $this->hasMany(Actividade::class, 'institucione_id');
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%")
                ->orWhereHas('ciudade', function ($query) use ($search) {
                    $query->where('nombre', 'like', "%{$search}%");
                        /* ->orWhere('apellido', 'like', "%{$search}%")
                        ->orWhere('numero_documento', 'like', "%{$search}%"); */
                });
            });
        });
    }
}
