<?php

use Illuminate\Support\Facades\Route;

Route::get('/app/{any?}', function () {
    $file = public_path('app/200.html');

    if (! file_exists($file)) {
        abort(404);
    }

    return response()->file($file);
})->where('any', '.*');
