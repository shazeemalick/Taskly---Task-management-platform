<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\WorkspaceController;
use App\Http\Controllers\Web\TaskController;
use App\Http\Controllers\Web\ProfileController;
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
    Route::post('/notifications/read', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/generate-bio', [ProfileController::class, 'generateBio'])->name('profile.generateBio');

    // Workspace Management
    Route::get('/workspaces/create', [WorkspaceController::class, 'create'])->name('workspaces.create');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::get('/workspaces/{id}', [WorkspaceController::class, 'show'])->name('workspaces.show');
    Route::patch('/workspaces/{id}', [WorkspaceController::class, 'update'])->name('workspaces.update');
    Route::get('/workspaces/{id}/risk', [WorkspaceController::class, 'assessRisk'])->name('workspaces.risk');
    Route::get('/workspaces/{id}/risk-assessment', [WorkspaceController::class, 'riskAssessment'])->name('workspaces.riskAssessment');
    Route::get('/workspaces/{id}/calendar', [WorkspaceController::class, 'calendar'])->name('workspaces.calendar');
    Route::get('/workspaces/{id}/gantt', [WorkspaceController::class, 'gantt'])->name('workspaces.gantt');
    Route::get('/workspaces/{id}/personnel', [WorkspaceController::class, 'personnel'])->name('workspaces.personnel');
    Route::get('/workspaces/{id}/settings', [WorkspaceController::class, 'settings'])->name('workspaces.settings');
    Route::get('/workspaces/{id}/templates', [WorkspaceController::class, 'suggestTemplates'])->name('workspaces.templates');
    Route::post('/workspaces/{id}/templates/adopt-batch', [WorkspaceController::class, 'adoptBatchTemplates'])->name('workspaces.adoptBatch');
    Route::post('/workspaces/{id}/templates/adopt', [WorkspaceController::class, 'adoptTemplate'])->name('workspaces.adoptTemplate');
    Route::get('/workspaces/{id}/tactical-objectives/create', [WorkspaceController::class, 'createTacticalObjective'])->name('workspaces.tactical.create');
    Route::post('/workspaces/{id}/tactical-objectives/generate', [WorkspaceController::class, 'generateTacticalObjectives'])->name('workspaces.tactical.generate');
    Route::post('/workspaces/{id}/invite', [WorkspaceController::class, 'invite'])->name('workspaces.invite');
    Route::post('/workspaces/{id}/invite-member', [WorkspaceController::class, 'inviteMember'])->name('workspaces.inviteMember');
    Route::post('/workspaces/{id}/optimize', [WorkspaceController::class, 'optimizePriorities'])->name('workspaces.optimize');
    Route::get('/join', [WorkspaceController::class, 'join'])->name('workspaces.join');

    // Task Management
    Route::get('/workspaces/{workspace_id}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/workspaces/{workspace_id}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::patch('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::post('/tasks/{id}/subtasks', [TaskController::class, 'storeSubtask'])->name('tasks.subtasks.store');
    Route::post('/tasks/{id}/attachments', [TaskController::class, 'storeAttachment'])->name('tasks.attachments.store');
    Route::get('/attachments/{id}/download', [TaskController::class, 'downloadAttachment'])->name('tasks.attachments.download');
    Route::post('/tasks/{id}/assignees', [TaskController::class, 'updateAssignees'])->name('tasks.assignees.update');
    Route::post('/tasks/{id}/comments', [TaskController::class, 'storeComment'])->name('tasks.comments.store');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
