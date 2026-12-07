<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paise extends Model
{
    use HasFactory;

    protected $table = 'paises';

    protected $fillable = [
        'nombre'
    ];


    public function ciudades()
    {
        return $this->hasMany(Ciudade::class, 'paise_id');
    }
}
