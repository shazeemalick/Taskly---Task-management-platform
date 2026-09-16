@extends('layouts.app')

@section('content')
<div class="bento-container bento-grid-4 workspace-layout" style="min-height: 80vh;">
    <!-- Persistent Sidebar -->
    <aside class="bento-box col-span-1 workspace-sidebar" style="display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem;">
        <h2 style="font-size: 1.1rem; font-weight: 900; color: var(--color-text-main); margin-bottom: 1rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">
            {{ $workspace->name }}
        </h2>
        
        <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="{{ route('workspaces.show', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.show') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                📋 Task Board
            </a>
            <a href="{{ route('workspaces.riskAssessment', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.riskAssessment') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                🛡️ Gen AI Risk Assessment
            </a>
            <a href="{{ route('workspaces.calendar', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.calendar') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                📅 Temporal Calendar
            </a>
            <a href="{{ route('workspaces.gantt', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.gantt') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                📊 Gantt Projection
            </a>
            <a href="{{ route('workspaces.personnel', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.personnel') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                👥 Personnel Report
            </a>
            <a href="{{ route('workspaces.tactical.create', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.tactical.create') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                ⚡ Create Objective
            </a>
            <a href="{{ route('workspaces.settings', $workspace->id) }}" class="nav-link {{ request()->routeIs('workspaces.settings') ? 'active' : '' }}" style="padding: 0.75rem; border-radius: var(--border-radius); color: var(--color-text-main); text-decoration: none; font-weight: 600; display: block; transition: background 0.2s;">
                ⚙️ Workspace Setting
            </a>
        </nav>
        
        <style>
            .workspace-sidebar .nav-link:hover {
                background: var(--color-bg);
            }
            .workspace-sidebar .nav-link.active {
                background: var(--color-primary);
                color: white !important;
            }
        </style>
    </aside>

    <!-- Main Workspace Content Area -->
    <main class="workspace-content col-span-3 lg:col-span-3" style="min-width: 0;">
        @yield('workspace-content')
    </main>
</div>
@endsection
