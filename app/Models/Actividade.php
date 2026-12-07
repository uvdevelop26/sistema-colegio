<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividade extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $fillable = [
        'fecha',
        'actividad',
        'institucione_id'
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function institucione()
    {
        return $this->belongsTo(Actividade::class, 'institucione_id');
    }
}
