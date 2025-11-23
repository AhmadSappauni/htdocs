<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = (object) [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'avatar' => '/img/budi.png',
        'isAdmin' => false
    ];

    return view('welcome', compact('user'));
});
