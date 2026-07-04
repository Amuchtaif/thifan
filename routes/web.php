<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Public\TrainerRegistrationController;

Auth::routes(['register' => false]);

Route::get('/pendaftaran-pelatih', [TrainerRegistrationController::class, 'create'])->name('register.create');
Route::post('/pendaftaran-pelatih', [TrainerRegistrationController::class, 'store'])->name('register.store');
Route::get('/pendaftaran-pelatih/sukses', [TrainerRegistrationController::class, 'success'])->name('register.success');

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('coaches', App\Http\Controllers\CoachController::class);
    Route::resource('lanahs', App\Http\Controllers\LanahController::class);
    Route::resource('tamids', App\Http\Controllers\TamidController::class);
    Route::get('sks/{sk}/pdf', [App\Http\Controllers\SkController::class, 'generatePdf'])->name('sks.pdf');
    Route::resource('sks', App\Http\Controllers\SkController::class);
    Route::resource('uniform-products', App\Http\Controllers\UniformProductController::class);
    Route::resource('uniform-orders', App\Http\Controllers\UniformOrderController::class);
    Route::resource('galleries', App\Http\Controllers\Admin\GalleryController::class);
    Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class);
    Route::resource('trainer-registrations', App\Http\Controllers\Admin\TrainerRegistrationController::class)->only(['index', 'show', 'destroy']);
    Route::post('trainer-registrations/{trainer_registration}/approve', [App\Http\Controllers\Admin\TrainerRegistrationController::class, 'approve'])->name('trainer-registrations.approve');
    Route::post('trainer-registrations/{trainer_registration}/reject', [App\Http\Controllers\Admin\TrainerRegistrationController::class, 'reject'])->name('trainer-registrations.reject');
    Route::post('sks/{sk}/approve', [App\Http\Controllers\SkController::class, 'approve'])->name('sks.approve');
    Route::post('sks/{sk}/reject', [App\Http\Controllers\SkController::class, 'reject'])->name('sks.reject');
});
