<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectDetailsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;


Route::get('/Homelayout',[HomeController:: class, 'Homelayout']);
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/skills', [HomeController::class, 'skill']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/services', [HomeController::class, 'services']);
Route::get('/projects', [HomeController::class, 'project']);
Route::get('/contact', [HomeController::class, 'contact']);






Route::get('/project/cambridge', [ProjectDetailsController::class, 'cambridge'])
    ->name('project.cambridge');

Route::get('/project/hospital', [ProjectDetailsController::class, 'hospital'])
    ->name('project.hospital');

Route::get('/project/restaurant', [ProjectDetailsController::class, 'restaurant'])
    ->name('project.restaurant');

Route::get('/project/agriculture', [ProjectDetailsController::class, 'agriculture'])
    ->name('project.agriculture');


    Route::prefix('admin')->group(function () {
Route::get('/', [AdminController::class, 'login'])
    ->name('admin.login');

Route::post('/login', [AdminController::class, 'loginSubmit'])
        ->name('admin.login.submit');

        Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->name('admin.logout');

 Route::get('/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

    });

    // 
    Route::post('/contact/store', [ContactController::class, 'store'])
    ->name('contact.store');

    Route::get('/admin/contacts', [ContactController::class, 'index'])
    ->name('admin.contacts.index');

   