@extends('layouts.workspace')

@section('workspace-content')
<div x-data="{ 
    showWelcome: ({{ $workspace->welcome_note ? 'true' : 'false' }} && !sessionStorage.getItem('dismissed_welcome_{{ $workspace->id }}')),
    templates: [],
    loadingTemplates: false,
    
    init() {
        if (this.showWelcome) {
            setTimeout(() => {
                this.showWelcome = false;
                sessionStorage.setItem('dismissed_welcome_{{ $workspace->id }}', 'true');
            }, 10000);
        }

        // @if($workspace->tasks()->count() === 0)
        //     this.fetchTemplates();
        // @endif

        if (window.Echo) {
            window.Echo.private('workspace.{{ $workspace->id }}')
                .listen('TaskStatusUpdated', (e) => {
                    window.location.reload();
                });
        }
    },

    openTaskPage(id) {
        window.location.href = `/tasks/${id}`;
    },

    async fetchTemplates() {
        this.loadingTemplates = true;
        try {
            const res = await fetch('{{ route('workspaces.templates', $workspace->id) }}');
            if (!res.ok) throw new Error('Intelligence sync failed.');
            const data = await res.json();
            if (Array.isArray(data)) {
                this.templates = data.map(t => ({ ...t, selected: true, adopting: false, adopted: false }));
            } else {
                this.templates = [];
            }
        } catch (e) {
            console.error('Tactical Blueprint Failure:', e);
            this.templates = [];
        } finally {
            this.loadingTemplates = false;
        }
    },

    get selectedCount() {
        return this.templates.filter(t => t.selected && !t.adopted).length;
    },

    async adoptBatch() {
        const selected = this.templates.filter(t => t.selected && !t.adopted);
        if (selected.length === 0 || this.loadingTemplates) return;
        
        this.loadingTemplates = true;
        try {
            const res = await fetch('{{ route('workspaces.adoptBatch', $workspace->id) }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({ templates: selected })
            });
            if (res.ok) {
                selected.forEach(t => t.adopted = true);
                setTimeout(() => window.location.reload(), 1000);
            }
        } finally {
            this.loadingTemplates = false;
        }
    },

    async adoptTemplate(title, description, priority, index) {
        if (this.templates[index].adopting) return;
        this.templates[index].adopting = true;
        try {
            const res = await fetch('{{ route('workspaces.adoptTemplate', $workspace->id) }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({ title, description, priority })
            });
            if (res.ok) {
                this.templates[index].adopted = true;
                setTimeout(() => window.location.reload(), 1000);
            }
        } finally {
            this.templates[index].adopting = false;
        }
    }
}">

    <!-- Welcome Note Snackbar -->
    @if($workspace->welcome_note)
    <div x-show="showWelcome" class="bento-box" style="position: fixed; bottom: 2rem; right: 2rem; z-index: 100; max-width: 300px; box-shadow: var(--shadow-lg);" x-cloak>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-primary); text-transform: uppercase;">Tactical Briefing</span>
            <button @click="showWelcome = false; sessionStorage.setItem('dismissed_welcome_{{ $workspace->id }}', 'true')" style="background: none; border: none; cursor: pointer; color: var(--color-text-muted);">✕</button>
        </div>
        <p style="font-size: 0.875rem; font-weight: 700; color: var(--color-text-main); font-style: italic;">"{{ $workspace->welcome_note }}"</p>
    </div>
    @endif

    <header class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 2rem; margin-bottom: 2rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <h1 class="page-title" style="margin-bottom: 0;">Task Board</h1>
                <span class="badge badge-primary">Active Board</span>
            </div>
            <p class="page-subtitle" style="margin-top: 0.5rem;">Strategic coordination for {{ $workspace->name }}.</p>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            @if($workspace->pivot->role === 'Manager')
                <form action="{{ route('workspaces.optimize', $workspace->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary">AI Optimize Workflow</button>
                </form>
                <a href="{{ route('workspaces.tactical.create', $workspace->id) }}" class="btn btn-secondary">⚡ Create Objective</a>
                <a href="{{ route('tasks.create', $workspace->id) }}" class="btn btn-primary">+ New Task</a>
            @else
                <span class="badge badge-secondary">Tactical Mode Active</span>
            @endif
        </div>
    </header>

    <!-- Workspace Strategic Overview (Detailed Dashboard Section) -->
    <div class="bento-container bento-grid-3" style="margin-bottom: 2rem;">
        <!-- Completion Rate -->
        @php
            $totalTasks = $tasks->count();
            $completedTasks = $tasks->where('status', 'Done')->count();
            $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
        @endphp
        <div class="bento-box bento-stat" style="background: linear-gradient(145deg, var(--color-surface), var(--color-bg));">
            <div class="stat-label">Mission Completion</div>
            <div class="stat-value {{ $completionRate == 100 ? 'text-success' : 'text-primary' }}" style="font-size: 3.5rem;">{{ $completionRate }}%</div>
            <div style="font-size: 0.75rem; color: var(--color-text-muted); font-weight: 700; margin-top: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ $completedTasks }} / {{ $totalTasks }} Objectives Done</div>
        </div>

        <!-- Temporal Status -->
        @php
            $daysRemaining = $workspace->ends_at ? \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($workspace->ends_at), false) : null;
        @endphp
        <div class="bento-box bento-stat" style="background: linear-gradient(145deg, var(--color-surface), var(--color-bg));">
            <div class="stat-label">Temporal Window</div>
            @if($daysRemaining !== null)
                <div class="stat-value {{ $daysRemaining < 0 ? 'text-danger' : 'text-primary' }}" style="font-size: 3.5rem;">{{ abs(intval($daysRemaining)) }}</div>
                <div style="font-size: 0.75rem; color: var(--color-text-muted); font-weight: 700; margin-top: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    {{ $daysRemaining < 0 ? 'Days Overdue' : 'Days Remaining' }}
                </div>
            @else
                <div class="stat-value text-muted" style="font-size: 3.5rem;">∞</div>
                <div style="font-size: 0.75rem; color: var(--color-text-muted); font-weight: 700; margin-top: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">No Target Deadline</div>
            @endif
        </div>

        <!-- Active Personnel & AI Status -->
        <div class="bento-box bento-stat" style="background: linear-gradient(145deg, var(--color-surface), var(--color-bg));">
            <div class="stat-label">Ecosystem Health</div>
            <div class="stat-value text-success" style="font-size: 3.5rem;">Optimal</div>
            <div style="font-size: 0.75rem; color: var(--color-text-muted); font-weight: 700; margin-top: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ $workspace->users()->count() }} Deployed Assets</div>
        </div>
    </div>

    <!-- AI Blueprint Suggestions Carousel -->
    <div x-show="templates.length > 0 || loadingTemplates" class="bento-box col-span-3" style="margin-bottom: 2rem;" x-cloak>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic;">AI Tactical Blueprints</h3>
            <button x-show="selectedCount > 0" @click="adoptBatch()" class="btn btn-primary">Deploy Selected Bundle</button>
        </div>

        <template x-if="loadingTemplates">
            <div style="text-align: center; padding: 2rem;">
                <p style="font-size: 0.875rem; font-weight: 800; color: var(--color-text-muted); font-style: italic;">Synthesizing Tactical Blueprints...</p>
            </div>
        </template>

        <div x-show="!loadingTemplates && templates.length > 0" style="display: flex; overflow-x: auto; gap: 1.5rem; padding-bottom: 1rem;">
            <template x-for="(temp, index) in templates" :key="index">
                <div class="bento-box" style="min-width: 300px; flex: 1; border: 1px solid var(--color-border); margin-bottom: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <input type="checkbox" x-model="temp.selected" x-show="!temp.adopted" style="accent-color: var(--color-primary);">
                        <span class="badge" :class="temp.priority === 'High' ? 'badge-danger' : 'badge-primary'" x-text="temp.priority"></span>
                    </div>
                    <h5 style="font-size: 1.1rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 0.5rem;" x-text="temp.title"></h5>
                    <p style="font-size: 0.875rem; font-weight: 500; color: var(--color-text-muted); font-style: italic; margin-bottom: 1.5rem;" x-text="temp.description"></p>
                    <button @click="adoptTemplate(temp.title, temp.description, temp.priority, index)" class="btn btn-secondary" style="width: 100%;" :disabled="temp.adopted || temp.adopting">
                        <span x-text="temp.adopting ? 'Deploying...' : (temp.adopted ? 'Objective Deployed' : 'Deploy Objective')"></span>
                    </button>
                </div>
            </template>
        </div>
    </div>

    <!-- Task Column Grid -->
    <div class="bento-container bento-grid-3">
        @foreach(['To Do', 'In Progress', 'Done'] as $status)
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h2 style="font-size: 0.875rem; font-weight: 900; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                        {{ $status == 'Done' ? 'Accomplished' : $status }}
                    </h2>
                    <span class="badge" style="background-color: var(--color-surface); color: var(--color-text-main);">
                        {{ $tasks->where('status', $status)->count() }}
                    </span>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @forelse($tasks->where('status', $status) as $task)
                        @php
                            $isManager = $workspace->pivot->role === 'Manager';
                            $isAssigned = $task->assigned_to === Auth::id() || $task->assignees->contains(Auth::id());
                            $isAuthorized = $isManager || $isAssigned;
                        @endphp
                        <div class="bento-box" style="margin-bottom: 0; padding: 1.5rem; cursor: {{ $isAuthorized ? 'pointer' : 'not-allowed' }}; opacity: {{ $isAuthorized ? '1' : '0.6' }};" @if($isAuthorized) @click="openTaskPage({{ $task->id }})" @endif>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <span class="badge {{ $task->priority == 'High' ? 'badge-danger' : ($task->priority == 'Medium' ? 'badge-warning' : 'badge-primary') }}">{{ $task->priority }}</span>
                                    @if(!$isAuthorized)
                                        <span class="badge badge-secondary">Locked</span>
                                    @endif
                                </div>

                                @if($isAuthorized)
                                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" @click.stop>
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" style="background: var(--color-bg); color: var(--color-text-main); border: 1px solid var(--color-border); border-radius: 0.25rem; font-size: 0.75rem; padding: 0.25rem; cursor: pointer;">
                                            <option value="To Do" {{ $task->status == 'To Do' ? 'selected' : '' }}>To Do</option>
                                            <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="Done" {{ $task->status == 'Done' ? 'selected' : '' }}>Done</option>
                                        </select>
                                    </form>
                                @endif
                            </div>
                            <h4 style="font-size: 1rem; font-weight: 900; color: var(--color-text-main); margin-bottom: 0.5rem;">{{ $task->title }}</h4>
                            <p style="font-size: 0.75rem; font-weight: 500; color: var(--color-text-muted); margin-bottom: 1rem;">{{ Str::limit($task->description, 60) }}</p>
                            
                            @if($task->time_progress !== null)
                                <div style="margin-bottom: 1rem;">
                                    <div style="display: flex; justify-content: space-between; font-size: 0.65rem; font-weight: 900; color: var(--color-text-muted); text-transform: uppercase; margin-bottom: 0.25rem;">
                                        <span>Temporal Shift</span>
                                        <span style="color: {{ $task->time_progress > 80 ? 'var(--color-danger)' : 'var(--color-primary)' }}">{{ round($task->time_progress) }}%</span>
                                    </div>
                                    <div style="width: 100%; height: 4px; background-color: var(--color-bg); border-radius: 2px; overflow: hidden;">
                                        <div style="height: 100%; width: {{ $task->time_progress }}%; background-color: {{ $task->time_progress > 80 ? 'var(--color-danger)' : 'var(--color-primary)' }};"></div>
                                    </div>
                                </div>
                            @endif
                            
                            <div style="border-top: 1px solid var(--color-border); padding-top: 1rem; display: flex; flex-direction: column; gap: 0.5rem;">
                                @if($task->assignee)
                                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-main);">Assignee: {{ $task->assignee->name }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 2rem; border: 2px dashed var(--color-border); border-radius: var(--border-radius-lg);">
                            <p style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); font-style: italic;">No objectives.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
