<?php

use Illuminate\Support\Facades\Route;

// 1. Route Halaman Utama Portfolio
Route::get('/', function () {
    return view('portfolio');
})->name('home');

// 2. Route Detail Project To-Do List
Route::get('/project/todolist', function () {
    return view('detail'); // sesuaikan dengan nama file blade detail Anda
})->name('project.todolist');

// 3. Route Detail Project Kasir Restoran
Route::get('/project/kasir', function () {
    return view('detail');
})->name('project.kasir');

// 4. Route Detail Project Nusantara Scent
Route::get('/project/nusantara-scent', function () {
    return view('detail');
})->name('project.nusantara-scent');