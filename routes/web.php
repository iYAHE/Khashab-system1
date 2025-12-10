<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('customers', CustomerController::class)->middleware('auth');
require __DIR__ . '/auth.php';

Route::resource('quotations', QuotationController::class);
Route::get('/quotations/{quotation}/pdf', [QuotationController::class, 'downloadPdf'])
    ->name('quotations.pdf');



Route::resource('projects', ProjectController::class)->middleware('auth');


Route::resource('payments', PaymentController::class)->middleware('auth');
Route::get('/projects/in-production', [ProjectController::class, 'inProduction'])
    ->name('projects.inProduction');

Route::get('/projects/completed', [ProjectController::class, 'completed'])
    ->name('projects.completed');

Route::get('/projects/awaiting-payment', [ProjectController::class, 'awaitingPayment'])
    ->name('projects.awaitingPayment');
