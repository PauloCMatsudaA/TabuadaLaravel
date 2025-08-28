<?php

use Illuminate\Support\Facades\Route;

Route::get('/tabuada/{n}', function (int $n) {
    $tabuada = [];
    for ($i = 1; $i <= 10; $i++) {
        $tabuada[$i] = $n * $i;
    }

    return view('tabuada', compact('n', 'tabuada'));
})->whereNumber('n');