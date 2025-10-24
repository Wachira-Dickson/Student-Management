<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
  //  return view('welcome');
//});

Route::get('/', function () {
    return 'Hello from laravel';
});

Route::get('about', function () {
    return 'About Us Page';
});

Route::prefix('details',)->group(function () {
    Route::get('students', function () {
    return 'Students Details Page';
    })->name('students-details');

    Route::get('teachers', function () {
    return 'Teachers Details Page';
    });
});

Route::get('student/{id}', function($id) {
    return 'Student number: ' . $id;
});

Route::get('student/{id}/{reg}', function($id, $reg) {
    return 'Student number: ' . $id . ' Registration number: ' . $reg;
});

Route::fallback(function () {
    return 'This page is not found, try again later.';
});

