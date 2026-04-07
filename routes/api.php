<?php

use App\Http\Controllers\Api\JobScannerApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/scan', [JobScannerApiController::class, 'scan']);
