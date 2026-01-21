<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{any}', function () {
    return view('index'); // or 'app' if you renamed index.html
})->where('any', '.*');


require __DIR__.'/api.php';


