<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'slug'
    ];


    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    //scope filter
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%")
                ->orWhere('estado', 'like', "%{$search}%");
                    /* ->orWhereHas('persona', function ($query) use ($search) {
                        $query->where('nombre', 'like', "%{$search}%")
                            ->orWhere('apellido', 'like', "%{$search}%")
                            ->orWhere('numero_documento', 'like', "%{$search}%");
                    }); */
            });
        });
    }
}
