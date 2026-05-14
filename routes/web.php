<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [StudetController::class, 'index'])
    ->middleware(['auth'])
->name('dashboard');
Route::post('/students', [StudetController::class, 'store'])->name('students.store');
Route::get('/students/{id}/edit', [StudetController::class, 'edit'])->name('students.edit');
Route::delete('/students/{id}', [StudetController::class, 'destroy'])->name('students.destroy');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/export.csv', function () {
    $students = \App\Models\Student::all();
    $csvData = "Name,Email,Course\n";
    foreach ($students as $student) {
        $csvData .= "{$student->name},{$student->email},{$student->course}\n";
    }
    return response($csvData)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="students.csv"');
})->name('students.export');

require __DIR__.'/auth.php';
