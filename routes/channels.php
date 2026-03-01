<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Private channel for real-time AI suggestion delivery
Broadcast::channel('user.{id}', function ($user, $id) {
    return $user->id == $id;
});
