<?php

namespace App;

use App\Models\Estado;

enum EstadoTicket: int
{
    case ASIGNADO = 1;
    case CANCELADO = 2;
    case CREADO = 3;
    case REASIGNADO = 4;
    case CERRADO = 5;
    case REASIGNAR = 6;


    public function nombre(): ?string
    {
        return Estado::where('id', $this->value)->value('nombre');
    }

}
