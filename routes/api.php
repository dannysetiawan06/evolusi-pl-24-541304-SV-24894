<?php

use App\Http\Controllers\PeralatanController;
use Illuminate\Support\Facades\Route;

Route::apiResource('peralatan', PeralatanController::class);
