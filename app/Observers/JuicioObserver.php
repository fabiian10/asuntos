<?php

namespace App\Observers;

use App\Models\Juicio;
use App\Models\Bitacora;
use App\Models\EstadoJuicio;
use Illuminate\Support\Facades\Auth;


class JuicioObserver
{
    /**
     * Handle the Juicio "created" event.
     */
    public function created(Juicio $juicio): void
    {
        $user = auth()->user();
        $this->registrarBitacora('create', $juicio, "Nuevo juicio creado por {$user->name} con id: {$juicio->id}");
        $this->registrarBitacoraEstadoJuicio($juicio, "{$user->name} ha creado el juicio {$juicio->id} con estado {$juicio->estadoJuicio->nombre}");
    }

    /**
     * Handle the Juicio "updated" event.
     */
    public function updated(Juicio $juicio): void
    {
        $user = auth()->user();
        $this->registrarBitacora('update', $juicio, "El juicio {$juicio->id} ha sido modificado por {$user->name}");
        
        if ($juicio->isDirty('estado_juicio_id')) {
            $this->registrarBitacoraEstadoJuicio($juicio, "{$user->name} ha modificado el estado del juicio {$juicio->id} a {$juicio->estadoJuicio->nombre}");
        }
    }

    /**
     * Handle the Juicio "deleted" event.
     */
    public function deleted(Juicio $juicio): void
    {
        $user = auth()->user();
        $this->registrarBitacora('delete', $juicio, "El juicio {$juicio->id} ha sido eliminado por {$user->name}");
    }

    /**
     * Handle the Juicio "restored" event.
     */
    public function restored(Juicio $juicio): void
    {
        //
    }

    /**
     * Handle the Juicio "force deleted" event.
     */
    public function forceDeleted(Juicio $juicio): void
    {
        //
    }

    private function registrarBitacora(string $movimiento, Juicio $juicio, string $descripcion): void
    {
        Bitacora::create([
            'movimiento' => $movimiento,
            'user_id' => Auth::id() ?? 1, // Usar 1 como fallback si no hay usuario autenticado
            'descripcion' => $descripcion,
            'sistema' => 'Juridico'
        ]);
    }

    private function registrarBitacoraEstadoJuicio(Juicio $juicio, string $descripcion): void
    {
        EstadoJuicio::create([
            'id_juicio' => $juicio->id,
            'descripcion' => $descripcion,
        ]);
    }
}
