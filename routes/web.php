<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
use App\Models\Student;

Route::get('/students', function () {
    return Student::all();
});
