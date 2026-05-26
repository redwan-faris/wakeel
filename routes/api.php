<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FamilyMemberController;
use App\Http\Controllers\FamilyPaymentController;
use App\Http\Controllers\FamilyRationController;
use App\Http\Controllers\FamilyRationProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductExpenseController;
use App\Http\Controllers\RationBuybackController;
use App\Http\Controllers\RationController;
use App\Http\Controllers\RationProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', UserController::class);
Route::apiResource('families', FamilyController::class);
Route::apiResource('family-members', FamilyMemberController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('rations', RationController::class);
Route::post('rations/{ration}/distribute', [RationController::class, 'distribute']);
Route::apiResource('ration-products', RationProductController::class);
Route::apiResource('family-rations', FamilyRationController::class);
Route::apiResource('family-ration-products', FamilyRationProductController::class);
Route::apiResource('family-payments', FamilyPaymentController::class);
Route::apiResource('product-expenses', ProductExpenseController::class);
Route::apiResource('ration-buybacks', RationBuybackController::class);

Route::get('activity-logs', [ActivityLogController::class, 'index']);
