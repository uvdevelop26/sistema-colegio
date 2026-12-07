<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ciudade extends Model
{
    use HasFactory;

    protected $table = 'ciudades';

    protected $fillable = [
        'nombre',
        'paise_id'
    ];

    public function paise()
    {
        return $this->belongsTo(Paise::class, 'paise_id');
    }

    public function personas()
    {
        return $this->hasMany(Persona::class, 'ciudade_id');
    }

    public function instituciones()
    {
        return $this->hasMany(Institucione::class, 'ciudade_id');
    }
}
