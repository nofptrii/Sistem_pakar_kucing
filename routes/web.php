<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosaController;

Route::get('/', [DiagnosaController::class, 'home'])->name('home');
Route::get('/diagnosa', [DiagnosaController::class, 'form'])->name('diagnosa.form');
Route::post('/diagnosa', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');
