<?php
use App\Http\Controllers\Api\FileUploadController;
use Illuminate\Support\Facades\Route;

Route::post('/upload-file', [FileUploadController::class, 'upload']);
Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});