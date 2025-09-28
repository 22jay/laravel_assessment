<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\UploadController;

Route::get('/', function(){ return 'Laravel Assessment Scaffold'; });
Route::post('/import/csv', [ImportController::class, 'import']);
Route::post('/upload/chunk', [UploadController::class, 'receiveChunk']);
Route::post('/upload/complete', [UploadController::class, 'completeUpload']);
