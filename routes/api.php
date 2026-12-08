<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TrainerController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\MembershipPlanController;
use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\PaymentController;

Route::apiResource('trainers', TrainerController::class);
Route::apiResource('members', MemberController::class);
Route::apiResource('membership-plans', MembershipPlanController::class);
Route::apiResource('memberships', MembershipController::class);
Route::apiResource('payments', PaymentController::class);
