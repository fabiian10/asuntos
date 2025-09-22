<?php

namespace App\Observers;

use App\Models\Oficio;
use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class OficioObserver
{
    /**
     * Handle the Oficio "created" event.
     */
    public function created(Oficio $oficio): void
    {
        $user = auth()->user();
        $this->registrarBitacora('create', $oficio, "Nuevo oficio creado por {$user->name} con id: {$oficio->id}");
    }

    /**
     * Handle the Oficio "updated" event.
     */
    public function updated(Oficio $oficio): void
    {
        $user = auth()->user();
        $this->registrarBitacora('update', $oficio, "El oficio con id {$oficio->id} ha sido modificado por {$user->name}");
    }

    /**
     * Handle the Oficio "deleted" event.
     */
    public function deleted(Oficio $oficio): void
    {
        $user = auth()->user();
        $this->registrarBitacora('delete', $oficio, "El oficio con id {$oficio->id} ha sido eliminado por {$user->name}");
    }

    /**
     * Handle the Oficio "restored" event.
     */
    public function restored(Oficio $oficio): void
    {
        //
    }

    /**
     * Handle the Oficio "force deleted" event.
     */
    public function forceDeleted(Oficio $oficio): void
    {
        //
    }

    private function registrarBitacora(string $movimiento, Oficio $oficio, string $descripcion): void
    {
        Bitacora::create([
            'movimiento' => $movimiento,
            'user_id' => Auth::id() ?? 1, // Usar 1 como fallback si no hay usuario autenticado
            'descripcion' => $descripcion,
            'sistema' => 'Asuntos Internos'
        ]);
    }
}
