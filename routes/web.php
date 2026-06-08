<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $name = "Sajed";
    return view('welcome', ['name' => $name]);
});
