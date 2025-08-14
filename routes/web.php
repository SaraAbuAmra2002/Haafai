<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::resource('assets', AssetController::class);
Route::resource('staffs', StaffController::class)->only(['index','show']);
