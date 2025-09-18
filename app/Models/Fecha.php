<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fecha extends Model
{
    protected $table = 'fechas_clave';
    protected $fillable = [
        'id_juicio',
        'titulo',
        'fecha',
        'color',
        'observaciones',
        'status',
    ];

    public function juicio()
    {
        return $this->belongsTo(Juicio::class, 'id_juicio', 'id');
    }
}
