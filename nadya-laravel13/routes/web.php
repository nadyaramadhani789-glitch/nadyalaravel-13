<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('home'));

Route::get('/about', fn() => view('about'));

Route::get('/skills', function () {
    $skills = ['HTML','CSS','PHP','Laravel','JavaScript'];
    return view('skills', compact('skills'));
});

Route::get('/projects', fn() => view('projects'));

Route::get('/contact', fn() => view('contact'));

Route::get('/', function () {
    return view('home');
});