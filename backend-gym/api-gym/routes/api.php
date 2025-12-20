<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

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

// Public routes (Authentication)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard routes
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('/monthly-revenue', [DashboardController::class, 'monthlyRevenue']);
        Route::get('/new-subscriptions', [DashboardController::class, 'newSubscriptions']);
        Route::get('/gym-stats', [DashboardController::class, 'gymStats']);
    });

    // Members routes
    Route::prefix('members')->group(function () {
        Route::get('/', [MemberController::class, 'index']);
        Route::post('/', [MemberController::class, 'store']);
        Route::get('/near-expiry', [MemberController::class, 'nearExpiry']);
        Route::get('/{id}', [MemberController::class, 'show']);
        Route::put('/{id}', [MemberController::class, 'update']);
        Route::delete('/{id}', [MemberController::class, 'destroy']);
        Route::post('/{id}/renew', [MemberController::class, 'renewMembership']);
    });

    // Trainers routes
    Route::prefix('trainers')->group(function () {
        Route::get('/', [TrainerController::class, 'index']);
        Route::post('/', [TrainerController::class, 'store']);
        Route::get('/{id}', [TrainerController::class, 'show']);
        Route::put('/{id}', [TrainerController::class, 'update']);
        Route::delete('/{id}', [TrainerController::class, 'destroy']);
        Route::get('/{id}/members', [TrainerController::class, 'members']);
        Route::post('/{id}/assign-member', [TrainerController::class, 'assignMember']);
        Route::post('/{id}/remove-member', [TrainerController::class, 'removeMember']);
    });

    // Check-in routes
    Route::prefix('check-ins')->group(function () {
        Route::get('/', [CheckInController::class, 'index']);
        Route::post('/', [CheckInController::class, 'store']);
        Route::get('/today-stats', [CheckInController::class, 'todayStats']);
        Route::get('/recent', [CheckInController::class, 'recent']);
        Route::get('/{id}', [CheckInController::class, 'show']);
        Route::delete('/{id}', [CheckInController::class, 'destroy']);
    });

    // Reports routes
    Route::prefix('reports')->group(function () {
        Route::get('/revenue-growth', [ReportController::class, 'revenueGrowth']);
        Route::get('/member-growth', [ReportController::class, 'memberGrowth']);
        Route::get('/retention-rate', [ReportController::class, 'retentionRate']);
        Route::get('/average-attendance', [ReportController::class, 'averageAttendance']);
        Route::get('/revenue-trend', [ReportController::class, 'revenueTrend']);
        Route::get('/membership-activity', [ReportController::class, 'membershipActivity']);
        Route::get('/membership-distribution', [ReportController::class, 'membershipDistribution']);
        Route::get('/quick-stats', [ReportController::class, 'quickStats']);
        Route::get('/export-all', [ReportController::class, 'exportAll']);
    });
});
