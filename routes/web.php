<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/iniziamo', function () {
    return view('start');
})->name('start');

Route::get('/domande-frequenti', function () {
    return view('faq');
})->name('faq');