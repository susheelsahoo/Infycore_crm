<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

Broadcast::channel('chat.user.{id}', function ($user, $id): bool {
    return $user->is_active && (string) $user->id === (string) $id;
});
