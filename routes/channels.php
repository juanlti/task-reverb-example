<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int)$user->id === (int)$id;
});


Broadcast::channel('tasks.{userId}', function ($user, $userId) {
    // ↑ Primer parámetro SIEMPRE es $user (usuario autenticado)
    // ↑ Segundo parámetro es el valor dinámico del canal
    return (int) $user->id === (int) $userId;
});
