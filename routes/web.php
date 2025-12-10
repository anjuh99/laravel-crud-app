<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [CalculationController::class, 'index']);

Route::post('/save-calculation', [CalculationController::class, 'store']);

// Delete Route එක
// Route::delete කියලමයි අපි පාවිච්චි කරන්නේ (post/get නෙවෙයි)
Route::delete('/delete-calculation/{id}', [CalculationController::class, 'destroy']);

// Edit Page එකට යන පාර
Route::get('/edit-calculation/{id}', [CalculationController::class, 'edit']);

// Update Route එක (PUT method)
Route::put('/update-calculation/{id}', [CalculationController::class, 'update']);