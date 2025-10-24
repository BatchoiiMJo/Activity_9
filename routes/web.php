<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/index', function () {
    return view('index');
})->name('index');

Route::get('/biodata', function () {
    return view('biodata');
})->name('biodata');


// Student routes
Route::prefix('student')->name('student.')->controller(StudentController::class)->group(function () {
    Route::get('/', 'index')->name('view');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}', 'show')->name('show');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
});


Route::prefix('photo', PhotoController::class);

Route::prefix('student', UserController::class);

Route::get('/forfun', [UserController::class, 'forfun'])->name('forfun');
Route::get('/example', [UserController::class, 'example'])->name('example');

//Course routes
Route::prefix('courses')->name('courses.')->controller(CourseController::class)->group(function () {
    Route::get('/', 'index')->name('view');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}', 'show')->name('show');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
});

Route::fallback(function () {
    return view('error');
});

Route::get('/test-mail', function () {
    Mail::to('luramylinjo@gmail.com')->send(new TestMail());
    return 'Email sent successfully!';
});

require __DIR__.'/auth.php';
