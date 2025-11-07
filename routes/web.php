<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;

Route::get('/', [QrCodeController::class, 'showForm'])->name('qr.form');
Route::post('/generate-qr', [QrCodeController::class, 'generateQr'])->name('qr.generate');
