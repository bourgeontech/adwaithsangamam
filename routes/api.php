<?php

use App\Http\Controllers\API\ComplaintController;
use App\Http\Controllers\API\DesignationController;
use App\Http\Controllers\API\DeviceController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\FamilyController;
use App\Http\Controllers\API\GroupController as ApiGroupController;
use App\Http\Controllers\API\MembershipController;
use App\Http\Controllers\API\NumberController;
use App\Http\Controllers\API\VersionController;
use App\Http\Controllers\API\PasswordResetController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AttendanceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/login/events', [AuthController::class, 'loginEvents']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
 Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    Route::get('/devices', [AuthController::class, 'devices']);
    Route::delete('/devices/{id}', [AuthController::class, 'revokeDevice']);

 Route::get('/attendance/events', [AttendanceController::class, 'events']);
    Route::get('/attendance/current-event', [AttendanceController::class, 'currentEventInfo']);
    Route::post('/attendance/scan', [AttendanceController::class, 'scan']);
    Route::post('/attendance/mark', [AttendanceController::class, 'mark']);
    Route::get('/attendance/report/{event}', [AttendanceController::class, 'report']);
    Route::get('/attendance/report', [AttendanceController::class, 'reportAll']);
    Route::get('/attendance/devotee/{unique_number}', [AttendanceController::class, 'devoteeScans']);
});

    

Route::post('/password/send-otp', [PasswordResetController::class, 'passwordReset']);
Route::post('/password/verify-otp', [PasswordResetController::class, 'verifyOtp']);
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword']);

