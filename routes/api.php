<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HierarchyController;
use App\Http\Controllers\Api\V1\HouseholdApiController;
use App\Http\Controllers\Api\V1\MemberApiController;
use App\Http\Controllers\Api\V1\SyncController;
use App\Http\Controllers\Api\V1\WorkflowController;
use App\Http\Controllers\Api\V1\DashboardApiController;
use App\Http\Controllers\Api\V1\ReportApiController;
use App\Http\Controllers\Api\V1\AuditLogApiController;

// Public auth routes
Route::post('v1/auth/login', [AuthController::class, 'login']);

Route::group(['prefix' => 'v1', 'as' => 'api.', 'middleware' => ['auth:sanctum']], function () {
    // Auth
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/refresh-token', [AuthController::class, 'refreshToken']);

    // Hierarchy
    Route::get('hierarchy/regions', [HierarchyController::class, 'regions']);
    Route::get('hierarchy/districts', [HierarchyController::class, 'districts']);
    Route::get('hierarchy/counties', [HierarchyController::class, 'counties']);
    Route::get('hierarchy/sub-counties', [HierarchyController::class, 'subCounties']);
    Route::get('hierarchy/parishes', [HierarchyController::class, 'parishes']);
    Route::get('hierarchy/villages', [HierarchyController::class, 'villages']);
    Route::get('hierarchy/assigned', [HierarchyController::class, 'assigned']);

    // Households
    Route::get('households', [HouseholdApiController::class, 'index']);
    Route::post('households', [HouseholdApiController::class, 'store']);
    Route::get('households/{uuid}', [HouseholdApiController::class, 'show']);
    Route::put('households/{uuid}', [HouseholdApiController::class, 'update']);
    Route::delete('households/{uuid}', [HouseholdApiController::class, 'destroy']);

    // Members
    Route::get('households/{uuid}/members', [MemberApiController::class, 'index']);
    Route::post('households/{uuid}/members', [MemberApiController::class, 'store']);
    Route::put('members/{uuid}', [MemberApiController::class, 'update']);
    Route::delete('members/{uuid}', [MemberApiController::class, 'destroy']);

    // Workflow
    Route::post('households/{uuid}/review', [WorkflowController::class, 'review']);
    Route::post('households/{uuid}/approve', [WorkflowController::class, 'approve']);
    Route::post('households/{uuid}/reject', [WorkflowController::class, 'reject']);
    Route::post('households/{uuid}/flag', [WorkflowController::class, 'flag']);
    Route::post('households/{uuid}/request-correction', [WorkflowController::class, 'requestCorrection']);

    // Sync
    Route::post('sync/upload', [SyncController::class, 'upload']);
    Route::get('sync/download', [SyncController::class, 'download']);
    Route::post('sync/check-conflicts', [SyncController::class, 'checkConflicts']);
    Route::get('sync/status', [SyncController::class, 'status']);

    // Dashboard & Reports
    Route::get('dashboard/summary', [DashboardApiController::class, 'summary']);
    Route::get('reports/households', [ReportApiController::class, 'households']);
    Route::get('reports/individuals', [ReportApiController::class, 'individuals']);
    Route::get('reports/voters', [ReportApiController::class, 'voters']);
    Route::get('reports/duplicates', [ReportApiController::class, 'duplicates']);

    // Audit Logs
    Route::get('audit-logs', [AuditLogApiController::class, 'index']);
});
