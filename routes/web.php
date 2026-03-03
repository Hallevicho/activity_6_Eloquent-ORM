<?php

use App\Http\Controllers\StudentController;

Route::prefix('activity6')->group(function () {
    Route::resource('students', StudentController::class);
});