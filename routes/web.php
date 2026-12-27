<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;

Route::get('/', function () {
    return redirect()->route('teachers.index');
});

Route::resource('teachers', TeacherController::class)
    ->except(['show']);
