<?php

use Illuminate\Support\Facades\Route;
use App\Domains\HumanResources\Controllers\AuthController;
use App\Domains\HumanResources\Controllers\UserManagementController;
use App\Domains\HumanResources\Controllers\RoleController;
use App\Domains\HumanResources\Controllers\PermissionController;
use App\Domains\HumanResources\Controllers\AuditLogController;

// HumanResources domain routes

// Public authentication routes (no prefix for login/register)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle.login');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/validate-token', [AuthController::class, 'validateToken']);

Route::prefix('humanresources')->middleware('auth:sanctum')->group(function () {

    // Protected authentication routes
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('logout-all', [AuthController::class, 'logoutFromAllDevices']);
    Route::post('refresh-token', [AuthController::class, 'refreshToken']);
    Route::get('me', [AuthController::class, 'me']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
    Route::get('sessions', [AuthController::class, 'sessions']);
    Route::delete('sessions/{tokenId}', [AuthController::class, 'revokeSession']);

    // User management routes
    Route::apiResource('users', UserManagementController::class);
    Route::post('users/{user}/assign-roles', [UserManagementController::class, 'assignRoles']);
    Route::delete('users/{user}/roles/{role}', [UserManagementController::class, 'removeRole']);
    Route::post('users/{user}/assign-permissions', [UserManagementController::class, 'assignPermissions']);
    Route::post('users/{user}/send-password-reset', [UserManagementController::class, 'sendPasswordReset']);
    Route::patch('users/{user}/toggle-active', [UserManagementController::class, 'toggleActive']);
    Route::get('users/{user}/activity', [UserManagementController::class, 'activity']);

    // Role Management routes
    Route::apiResource('roles', RoleController::class)->middleware('permission:manage-roles');
    Route::post('roles/{role}/permissions', [RoleController::class, 'assignPermissions'])->middleware('permission:manage-roles');
    Route::delete('roles/{role}/permissions/{permission}', [RoleController::class, 'removePermission'])->middleware('permission:manage-roles');
    Route::get('roles/{role}/users', [RoleController::class, 'users'])->middleware('permission:manage-roles');

        // Permission Management routes
    Route::apiResource('permissions', PermissionController::class)->middleware('permission:manage-permissions');
    Route::get('permissions/{permission}/roles', [PermissionController::class, 'roles'])->middleware('permission:manage-permissions');
    Route::get('permissions/{permission}/users', [PermissionController::class, 'users'])->middleware('permission:manage-permissions');
    Route::get('permissions/modules', [PermissionController::class, 'modules'])->middleware('permission:manage-permissions');

    // Audit Log routes
    Route::prefix('audit-logs')->group(function () {
        Route::get('/', [AuditLogController::class, 'index']);
        Route::get('/statistics', [AuditLogController::class, 'statistics']);
        Route::get('/export', [AuditLogController::class, 'export']);
        Route::get('/model/{modelType}/{modelId}', [AuditLogController::class, 'modelHistory']);
        Route::get('/user/{userId}/activity', [AuditLogController::class, 'userActivity']);
        Route::get('/{auditLog}', [AuditLogController::class, 'show']);
    });
});