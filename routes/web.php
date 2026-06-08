<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'articles' => \App\Models\Article::latest()->get(),
    ]);
});

Route::get('/hello', function () {
    return 'hello world';
});

Route::get('/hello/{name}', function (string $name) {
    return 'hello ' .$name;
});

