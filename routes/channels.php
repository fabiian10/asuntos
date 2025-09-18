<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

/* //En caso de querer hacerlo privado y que solo los Agentes y Administradores puedan escuchar
Broadcast::channel('ticket-asignado', function ($user) {
    return $user->hasRole(['Agente','Administrador']);
}); */

/* //En caso de querer hacerlo privado y que solo el usuario asignado pueda escuchar
Broadcast::channel('ticket.{user_id}', function ($user, $user_id) {
    return (int) $user->id === (int) $user_id;
}); */
