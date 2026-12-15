<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/tables', 'tables')->name('tables');
Route::view('/forms', 'forms')->name('forms');
Route::view('/buttons', 'buttons')->name('buttons');
Route::view('/blank', 'blank')->name('blank');
Route::view('/login', 'login')->name('login');
Route::view('/404', 'error404')->name('error404');
Route::view('/pertemuan-14', 'pertemuan14')->name('pertemuan14');
