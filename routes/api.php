<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('api.simple')->group(function () {
    // Authentication
    Route::post('/auth/login', [App\Http\Controllers\Api\ApiAuthController::class, 'login']);
    Route::post('/auth/register', [App\Http\Controllers\Api\ApiAuthController::class, 'register']);

    // Ping for connectivity test
    Route::get('/ping', function () {
        return response()->json(['status' => 'success', 'message' => 'Ecosystem Sync Active']);
    });

    // Workspaces
    Route::get('/workspaces', [App\Http\Controllers\Api\ApiWorkspaceController::class, 'index']);
    Route::post('/workspaces', [App\Http\Controllers\Api\ApiWorkspaceController::class, 'store']);
    Route::get('/workspaces/{id}', [App\Http\Controllers\Api\ApiWorkspaceController::class, 'show']);
    Route::post('/workspaces/{id}/risk', [App\Http\Controllers\Api\ApiWorkspaceController::class, 'assessRisk']);
    Route::post('/workspaces/{id}/optimize', [App\Http\Controllers\Api\ApiWorkspaceController::class, 'optimizePriorities']);
    Route::post('/workspaces/{id}/invite', [App\Http\Controllers\Api\ApiWorkspaceController::class, 'inviteMember']);

    // Tasks (Objectives)
    Route::get('/workspaces/{workspaceId}/tasks', [App\Http\Controllers\Api\ApiTaskController::class, 'index']);
    Route::post('/workspaces/{workspaceId}/tasks', [App\Http\Controllers\Api\ApiTaskController::class, 'store']);
    Route::get('/tasks/{id}', [App\Http\Controllers\Api\ApiTaskController::class, 'show']);
    Route::patch('/tasks/{id}/status', [App\Http\Controllers\Api\ApiTaskController::class, 'updateStatus']);
    Route::post('/tasks/{id}/subtasks', [App\Http\Controllers\Api\ApiTaskController::class, 'storeSubtask']);
    Route::post('/tasks/{id}/comments', [App\Http\Controllers\Api\ApiTaskController::class, 'storeComment']);

    // Profile
    Route::get('/profile', [App\Http\Controllers\Api\ApiProfileController::class, 'show']);
    Route::patch('/profile', [App\Http\Controllers\Api\ApiProfileController::class, 'update']);
    Route::post('/profile/forge-bio', [App\Http\Controllers\Api\ApiProfileController::class, 'forgeBio']);
});
