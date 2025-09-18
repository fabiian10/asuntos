<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'bitacoras';
    protected $fillable = ['movimiento', 'descripcion', 'sistema', 'user_id'];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    protected $attributes = [
        'sistema' => 'Juridico'
    ];
}
