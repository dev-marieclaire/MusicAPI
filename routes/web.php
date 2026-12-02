<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/songs', function ()
{
    return view('songs');
})->name('songs');

Route::get('/singers', function ()
{
    return view('singers');
})->name('singers');
