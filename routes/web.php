<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/songs', function ()
{
    return view('songs');
})->name('songs');

Route::get('/composers', function ()
{
    return view('composers');
})->name('composers');
