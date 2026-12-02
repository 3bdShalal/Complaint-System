<?php

use Illuminate\Support\Facades\Route;
use App\Models\departments;
use App\Models\levels;
use App\Http\Controllers\complaint;
use App\Http\Controllers\department;

Route::get('/', function () {
    $department = departments::all();
    return view('complaint.complain', compact('department'));
});

Route::get('/department', function () {
    $level = levels::all();
    return view('complaint.department', compact('level'));
});

Route::resource('complaint', complaint::class);
Route::resource('dept', department::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
