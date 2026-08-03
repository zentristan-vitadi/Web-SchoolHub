<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\DashboardController;



Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/programs', function () {
    return view('admin.programs.create');
})->name('programs.create');

Route::get('/facilities', function () {
    return view('admin.facilities.create');
})->name('facilities.create');

Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
Route::delete('/programs/{id}', [ProgramController::class, 'destroy'])->name('programs.destroy');

Route::get('/programs/{id}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
Route::put('/programs/{id}', [ProgramController::class, 'update'])->name('programs.update');

Route::get('/facilities/create', [FacilityController::class, 'create'])->name('facilities.create');
Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
Route::delete('/facilities/{id}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

Route::get('/facilities/{id}/edit', [FacilityController::class, 'edit'])->name('facilities.edit');
Route::put('/facilities/{id}', [FacilityController::class, 'update'])->name('facilities.update');

Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
Route::delete('/activities/{id}', [ActivityController::class, 'destroy'])->name('activities.destroy');

Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');

Route::get('/', [HomeController::class, 'index']);
Route::get('/programs/{id}', [ProgramController::class, 'show'])->name('programs.show');
Route::get('/facilities/{id}', [FacilityController::class, 'show'])->name('facilities.show');


 
