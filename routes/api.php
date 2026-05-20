<?php

use App\Models\Joke;
use Illuminate\Support\Facades\Route;

Route::get('/jokes', function () {
    return Joke::orderByDesc('id')->get();
});
