<?php

namespace App\Observers;

use App\Models\Fecha;
use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class FechaObserver
{
    /**
     * Handle the Fecha "created" event.
     */
    public function created(Fecha $fecha): void
    {
        $user = auth()->user();
        $this->registrarBitacora('create', $fecha, "Nueva fecha creada por {$user->name} con id: {$fecha->id}");
    }

    /**
     * Handle the Fecha "updated" event.
     */
    public function updated(Fecha $fecha): void
    {
        $user = auth()->user();
        $this->registrarBitacora('update', $fecha, "La fecha con id {$fecha->id} ha sido modificada por {$user->name}");
    }

    /**
     * Handle the Fecha "deleted" event.
     */
    public function deleted(Fecha $fecha): void
    {
        $user = auth()->user();
        $this->registrarBitacora('delete', $fecha, "La fecha con id {$fecha->id} ha sido eliminada por {$user->name}");
    }

    /**
     * Handle the Fecha "restored" event.
     */
    public function restored(Fecha $fecha): void
    {
        //
    }

    /**
     * Handle the Fecha "force deleted" event.
     */
    public function forceDeleted(Fecha $fecha): void
    {
        //
    }

    private function registrarBitacora(string $movimiento, Fecha $fecha, string $descripcion): void
    {
        Bitacora::create([
            'movimiento' => $movimiento,
            'user_id' => Auth::id() ?? 1, // Usar 1 como fallback si no hay usuario autenticado
            'descripcion' => $descripcion,
            'sistema' => 'Juridico'
        ]);
    }
}
