@extends('layouts.app')

@section('content')
<header class="page-header">
    <h1 class="page-title">Your Ecosystem</h1>
    <p class="page-subtitle">Coordinate your projects with surgical precision.</p>
</header>

<div class="bento-container bento-grid-4 mb-8">
    <!-- Top Stats -->
    <div class="bento-box bento-stat">
        <div class="stat-label">Workspaces</div>
        <div class="stat-value primary">{{ $stats['workspaces_count'] }}</div>
    </div>
    <div class="bento-box bento-stat">
        <div class="stat-label">Total Tasks</div>
        <div class="stat-value">{{ $stats['total_tasks'] }}</div>
    </div>
    <div class="bento-box bento-stat">
        <div class="stat-label">Assigned to You</div>
        <div class="stat-value danger">{{ $stats['assigned_pending'] }}</div>
    </div>
    <div class="bento-box bento-stat bento-hero bento-interactive" onclick="window.location.href='{{ route('workspaces.create') }}'">
        <span class="badge badge-primary mb-2">Initialize</span>
        <div style="font-weight: 800; font-size: 1.1rem; color: var(--color-primary);">+ New Ecosystem</div>
    </div>

    <!-- Global Tactical Overview Chart -->
    <div class="bento-box col-span-4 lg:col-span-4">
        <div class="section-header" style="margin-bottom: 1.5rem;">
            <h2 class="section-title" style="margin: 0; font-size: 1.25rem;">Global Tactical Overview</h2>
            <span class="badge badge-secondary">Ecosystem Intelligence</span>
        </div>
        
        <div style="position: relative; height: 300px; width: 100%;" 
             x-data="{ 
                 chartData: {{ json_encode($allTasksData) }},
                 init() {
                     const ctx = this.$refs.chartCanvas.getContext('2d');
                     new Chart(ctx, {
                         type: 'bar',
                         data: {
                             labels: ['To Do', 'In Progress', 'Done'],
                             datasets: [{
                                 label: 'Objective Distribution',
                                 data: [this.chartData['To Do'], this.chartData['In Progress'], this.chartData['Done']],
                                 backgroundColor: [
                                     'rgba(148, 163, 184, 0.5)',
                                     'rgba(14, 165, 233, 0.5)',
                                     'rgba(16, 185, 129, 0.5)'
                                 ],
                                 borderColor: [
                                     'rgb(148, 163, 184)',
                                     'rgb(14, 165, 233)',
                                     'rgb(16, 185, 129)'
                                 ],
                                 borderWidth: 1,
                                 borderRadius: 4
                             }]
                         },
                         options: {
                             responsive: true,
                             maintainAspectRatio: false,
                             scales: {
                                 y: {
                                     beginAtZero: true,
                                     ticks: { precision: 0, color: '#94a3b8', font: { family: 'Inter', weight: 'bold' } },
                                     grid: { color: 'rgba(255,255,255,0.05)' }
                                 },
                                 x: {
                                     ticks: { color: '#e2e8f0', font: { family: 'Inter', weight: '800' } },
                                     grid: { display: false }
                                 }
                             },
                             plugins: {
                                 legend: { display: false }
                             }
                         }
                     });
                 }
             }">
            <canvas x-ref="chartCanvas"></canvas>
        </div>
    </div>

    <!-- My Assignments Section -->
    @if($assignedTasks->count() > 0)
        <div class="bento-box col-span-4" style="background-color: transparent; border: none; padding: 0; box-shadow: none;">
            <div class="section-header">
                <h2 class="section-title">Tactical Objectives</h2>
                <span class="badge badge-danger">Immediate Action Required</span>
            </div>
            
            <div class="bento-container bento-grid-3">
                @foreach($assignedTasks as $task)
                    <div class="bento-box">
                        <div class="flex items-center justify-between mb-4">
                            <span class="badge badge-primary">{{ $task->workspace->name }}</span>
                            <span class="badge {{ $task->priority === 'High' ? 'badge-danger' : ($task->priority === 'Medium' ? 'badge-warning' : 'badge-success') }}">
                                {{ $task->priority }}
                            </span>
                        </div>
                        <h4 class="card-title">{{ $task->title }}</h4>
                        <p class="card-desc">{{ $task->description ?? 'No specific briefing provided for this objective.' }}</p>

                        @if($task->time_progress !== null)
                            <div class="progress-container">
                                <div class="progress-label">
                                    <span>Temporal Progress</span>
                                    <span class="{{ $task->time_progress > 80 ? 'text-danger' : 'text-primary' }}">{{ round($task->time_progress) }}%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill {{ $task->time_progress > 80 ? 'danger' : '' }}" style="width: {{ $task->time_progress }}%"></div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="card-footer mt-4">
                            <div class="text-muted" style="font-size: 0.75rem; font-weight: 700;">
                                Status: {{ $task->status }}
                            </div>
                            <a href="{{ route('workspaces.show', $task->workspace_id) }}" style="font-size: 0.75rem; font-weight: 800; color: var(--color-primary); text-transform: uppercase;">
                                Go to Ecosystem →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Personal Ecosystems -->
    <div class="bento-box col-span-4" style="background-color: transparent; border: none; padding: 0; box-shadow: none;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Personal Ecosystems</h2>
                <div class="section-subtitle">Foundations established by you</div>
            </div>
        </div>
        
        <div class="bento-container bento-grid-3">
            @forelse($ownedWorkspaces as $workspace)
                <div class="bento-box bento-interactive" onclick="window.location.href='{{ route('workspaces.show', $workspace->id) }}'">
                    <h3 class="card-title">{{ $workspace->name }}</h3>
                    @if($workspace->started_at || $workspace->ends_at)
                        <div class="flex items-center gap-2 text-muted mb-4" style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">
                            @if($workspace->started_at && $workspace->ends_at)
                                {{ \Carbon\Carbon::parse($workspace->started_at)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($workspace->ends_at)->format('M d, Y') }}
                            @elseif($workspace->ends_at)
                                Expires {{ \Carbon\Carbon::parse($workspace->ends_at)->format('M d, Y') }}
                            @endif
                        </div>
                    @endif
                    <p class="card-desc">{{ $workspace->description ?? 'No strategic brief provided for this workspace.' }}</p>
                    
                    <div class="card-footer">
                        <div class="flex flex-col" style="gap: 0;">
                            <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase;">Operational Tasks</span>
                            <span style="font-size: 1.25rem; font-weight: 900;">{{ $workspace->tasks_count }}</span>
                        </div>
                        <div class="btn-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3">
                    <div class="empty-state bento-box">
                        You haven't established any personal ecosystems yet.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Strategic Assignments -->
    @if($collaborativeWorkspaces->count() > 0)
    <div class="bento-box col-span-4" style="background-color: transparent; border: none; padding: 0; box-shadow: none;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Strategic Assignments</h2>
                <div class="section-subtitle">Joint Operations & Collaborations</div>
            </div>
        </div>
        
        <div class="bento-container bento-grid-3">
            @foreach($collaborativeWorkspaces as $workspace)
                <div class="bento-box bento-interactive" style="background-color: var(--color-bg);" onclick="window.location.href='{{ route('workspaces.show', $workspace->id) }}'">
                    <div class="flex items-center justify-between mb-4">
                        <span class="badge badge-primary">Collaborative</span>
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase;">Owner: {{ $workspace->owner->name }}</span>
                    </div>
                    
                    <h3 class="card-title">{{ $workspace->name }}</h3>
                    <p class="card-desc">{{ $workspace->description ?? 'Ongoing collaborative operation.' }}</p>
                    
                    <div class="card-footer">
                        <div class="flex flex-col" style="gap: 0;">
                            <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase;">Active Tasks</span>
                            <span style="font-size: 1.25rem; font-weight: 900; color: var(--color-primary);">{{ $workspace->tasks_count }}</span>
                        </div>
                        <div class="btn-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
