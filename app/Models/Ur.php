<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\Attributes\Ticket;

class Ur extends Model
{

    protected $table = 'urs';
    protected $fillable = ['nombre', 'id_padre', 'children'];

    public function tickets ()
    {
        return $this->hasMany(Ticket::class);
    }

    public function children()
    {
        return $this->hasMany(Ur::class, 'id_padre');
    }

    public function parent()
    {
        return $this->belongsTo(Ur::class, 'id_padre');
    }
}
