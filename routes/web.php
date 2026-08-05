<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Public\TrainerRegistrationController;

Auth::routes(['register' => false]);

Route::get('/pendaftaran-pelatih', [TrainerRegistrationController::class, 'create'])->name('register.create');
Route::post('/pendaftaran-pelatih', [TrainerRegistrationController::class, 'store'])->name('register.store');
Route::get('/pendaftaran-pelatih/sukses', [TrainerRegistrationController::class, 'success'])->name('register.success');
Route::post('/pendaftaran-pelatih/generate-niath', [TrainerRegistrationController::class, 'generateNiath'])->name('register.generate-niath');


Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('coaches/export', [App\Http\Controllers\CoachController::class, 'export'])->name('coaches.export');
    Route::post('coaches/generate-niath', [App\Http\Controllers\CoachController::class, 'generateNiath'])->name('coaches.generate-niath');
    Route::post('coaches/{coach}/reset-password', [App\Http\Controllers\CoachController::class, 'resetPassword'])->name('coaches.reset-password');
    Route::post('coaches/{coach}/toggle-status', [App\Http\Controllers\CoachController::class, 'toggleStatus'])->name('coaches.toggle-status');
    Route::resource('coaches', App\Http\Controllers\CoachController::class);
    Route::post('lanahs/bulk-delete', [App\Http\Controllers\LanahController::class, 'bulkDestroy'])->name('lanahs.bulk-delete');
    Route::resource('lanahs', App\Http\Controllers\LanahController::class);
    Route::post('tamids/bulk-delete', [App\Http\Controllers\TamidController::class, 'bulkDestroy'])->name('tamids.bulk-delete');
    Route::get('tamids/template', [App\Http\Controllers\TamidController::class, 'downloadTemplate'])->name('tamids.template');
    Route::post('tamids/import', [App\Http\Controllers\TamidController::class, 'import'])->name('tamids.import');
    Route::resource('tamids', App\Http\Controllers\TamidController::class);
    Route::get('sks/{sk}/pdf', [App\Http\Controllers\SkController::class, 'generatePdf'])->name('sks.pdf');
    Route::resource('sks', App\Http\Controllers\SkController::class);
    Route::resource('uniform-products', App\Http\Controllers\UniformProductController::class);
    Route::post('uniform-orders/bulk-delete', [App\Http\Controllers\UniformOrderController::class, 'bulkDestroy'])->name('uniform-orders.bulk-delete');
    Route::post('uniform-orders/{uniformOrder}/upload-bukti', [App\Http\Controllers\UniformOrderController::class, 'uploadBukti'])->name('uniform-orders.upload-bukti');
    Route::patch('uniform-orders/{uniformOrder}/status', [App\Http\Controllers\UniformOrderController::class, 'updateStatus'])->name('uniform-orders.update-status');
    Route::post('uniform-orders/{uniformOrder}/payments', [App\Http\Controllers\UniformOrderController::class, 'storePayment'])->name('uniform-orders.payments.store');
    Route::delete('uniform-orders/{uniformOrder}/payments/{payment}', [App\Http\Controllers\UniformOrderController::class, 'destroyPayment'])->name('uniform-orders.payments.destroy');
    Route::resource('uniform-orders', App\Http\Controllers\UniformOrderController::class);
    Route::resource('galleries', App\Http\Controllers\Admin\GalleryController::class);
    Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class);
    Route::resource('trainer-registrations', App\Http\Controllers\Admin\TrainerRegistrationController::class)->only(['index', 'show', 'destroy']);
    Route::post('trainer-registrations/{trainer_registration}/approve', [App\Http\Controllers\Admin\TrainerRegistrationController::class, 'approve'])->name('trainer-registrations.approve');
    Route::post('trainer-registrations/{trainer_registration}/reject', [App\Http\Controllers\Admin\TrainerRegistrationController::class, 'reject'])->name('trainer-registrations.reject');
    Route::post('sks/{sk}/approve', [App\Http\Controllers\SkController::class, 'approve'])->name('sks.approve');
    Route::post('sks/{sk}/reject', [App\Http\Controllers\SkController::class, 'reject'])->name('sks.reject');
    Route::get('profile/settings', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.settings');
    Route::put('profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});
