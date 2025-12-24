<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MembershipController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Membership validation endpoint
Route::get('/validate-membership/{membershipNumber}', [MembershipController::class, 'validateMembership'])
    ->where('membershipNumber', '[0-9]+')
    ->name('api.membership.validate');
