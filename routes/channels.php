<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('presence.status', function ($user) {
    // Only return data if the user is actually authenticated
    if (auth('admin')->check() || auth('customer')->check()) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'type' => auth('admin')->check() ? 'admin' : 'customer'
        ];
    }
    return false;
}, ['guards' => ['admin', 'customer', 'web']]);
