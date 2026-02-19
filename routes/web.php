<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\WorkspaceController;
use App\Http\Controllers\Web\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Workspace Management
    Route::get('/workspaces/create', [WorkspaceController::class, 'create'])->name('workspaces.create');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::get('/workspaces/{id}', [WorkspaceController::class, 'show'])->name('workspaces.show');
    Route::patch('/workspaces/{id}', [WorkspaceController::class, 'update'])->name('workspaces.update');
Route::get('/workspaces/{id}/risk', [WorkspaceController::class, 'assessRisk'])->name('workspaces.risk');
    Route::post('/workspaces/{id}/invite', [WorkspaceController::class, 'invite'])->name('workspaces.invite');
    Route::post('/workspaces/{id}/invite-member', [WorkspaceController::class, 'inviteMember'])->name('workspaces.inviteMember');
    Route::post('/workspaces/{id}/optimize', [WorkspaceController::class, 'optimizePriorities'])->name('workspaces.optimize');
    Route::get('/join', [WorkspaceController::class, 'join'])->name('workspaces.join');

    // Task Management
    Route::get('/workspaces/{workspace_id}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/workspaces/{workspace_id}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
