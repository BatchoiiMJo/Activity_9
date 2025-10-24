<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Components\button;

Route::get('/', function () {
    return view('index');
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

//students routes
//Route::group(['prefix' => 'student', 'as' => 'student.' , 'controller' => UserController::class], function () {
//Route::get('/', 'students_view')->name('view');
//Route::get('/create', 'students_create')->name('create');
//Route::get('/edit', 'students_edit')->name('edit');
//Route::get('/delete', 'students_delete')->name('delete');
//});

//Route::group(['prefix' => 'student', 'as' => 'student.'], function () {
//Route::get('/', [UserController::class, 'students_view'])->name('view');
//Route::get('/create', [UserController::class, 'students_create'])->name('create');
//Route::get('/edit', [UserController::class, 'students_edit'])->name('edit');
//Route::get('/delete', [UserController::class, 'students_delete'])->name('delete');
//});

