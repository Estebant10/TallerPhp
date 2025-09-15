<?php

use App\Http\Controllers\TallerController;

Route::get('/', [TallerController::class, 'index']);
Route::post('/employees', [TallerController::class, 'processEmployees'])->name('employees.process');
Route::post('/sales', [TallerController::class, 'processSales'])->name('sales.process');
Route::post('/calculations', [TallerController::class, 'processCalculations'])->name('calculations.process');

Route::post('/generate-pdf', [TallerController::class, 'generatePdf'])->name('pdf.generate');
Route::post('/upload-image', [TallerController::class, 'uploadImage'])->name('image.upload');
Route::post('/send-mail', [TallerController::class, 'sendMail'])->name('mail.send');

//use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//   return view('welcome');
//});
