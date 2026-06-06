<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;

Route::apiResource('residents', ResidentController::class);
Route::apiResource('houses', HouseController::class);
Route::apiResource('payments', PaymentController::class);
Route::apiResource('expenses', ExpenseController::class);

Route::get('reports/summary', [ReportController::class, 'summary']);
Route::get('reports/detail/{year_month}', [ReportController::class, 'detail']);
