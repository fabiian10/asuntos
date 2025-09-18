<?php

namespace App\Observers;

use App\Models\Bitacora;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;

class DocumentoObserver
{
    /**
     * Handle the Documento "created" event.
     */
    public function created(Documento $documento): void
    {
        $user = auth()->user();
        $this->registrarBitacora('create', $documento, "{$user->name} subió un documento al juicio {$documento->id_juicio}");
    }

    /**
     * Handle the Documento "updated" event.
     */
    public function updated(Documento $documento): void
    {
        $user = auth()->user();
        $this->registrarBitacora('update', $documento, "{$user->name} actualizó un documento del juicio {$documento->id_juicio}");
    }

    /**
     * Handle the Documento "deleted" event.
     */
    public function deleted(Documento $documento): void
    {
        $user = auth()->user();
        $this->registrarBitacora('delete', $documento, "{$user->name} eliminó un documento del juicio {$documento->id_juicio}");
    }

    /**
     * Handle the Documento "restored" event.
     */
    public function restored(Documento $documento): void
    {
        //
    }

    /**
     * Handle the Documento "force deleted" event.
     */
    public function forceDeleted(Documento $documento): void
    {
        //
    }

    private function registrarBitacora(string $movimiento, Documento $documento, string $descripcion): void
    {
        Bitacora::create([
            'movimiento' => $movimiento,
            'user_id' => Auth::id() ?? 1, // Usar 1 como fallback si no hay usuario autenticado
            'descripcion' => $descripcion,
            'sistema' => 'Juridico'
        ]);
    }
}
