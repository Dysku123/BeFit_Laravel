<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExerciseTypeController;
use App\Http\Controllers\TrainingSessionController;
use App\Http\Controllers\StatisticsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('training-sessions', TrainingSessionController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/stats', [StatisticsController::class, 'index'])->name('stats.index');
});

Route::resource('exercise-types', ExerciseTypeController::class);
Route::post('/training-sessions/{id}/exercises', [TrainingSessionController::class, 'storeExercise'])->name('training-sessions.exercises.store');
Route::delete('/training-exercises/{id}', [TrainingSessionController::class, 'destroyExercise'])->name('training-exercises.destroy');
Route::get('/training-exercises/{id}/edit', [TrainingSessionController::class, 'editExercise'])->name('training-exercises.edit');
Route::put('/training-exercises/{id}', [TrainingSessionController::class, 'updateExercise'])->name('training-exercises.update');
Route::get('/training-sessions/{training_session_id}/exercises/create', [TrainingSessionController::class, 'createExercise'])->name('training-exercises.create');



require __DIR__.'/auth.php';
