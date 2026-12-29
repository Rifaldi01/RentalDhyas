<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('integration.rental.employe', function ($user) {
    return $user->hasRole('employe');
});

Broadcast::channel('integration.rental.user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
