@extends('layouts.app')

@section('content')
<div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 py-10">
    <header class="mb-12">
        <h1 class="text-4xl font-black tracking-tight text-slate-800">Your Ecosystem</h1>
        <p class="mt-2 text-slate-500 font-medium">Coordinate your projects with surgical precision.</p>
    </header>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 gap-10 sm:grid-cols-3 mb-16">
        <div class="bg-nm-bg shadow-nm-out rounded-[2rem] p-8 nm-transition hover:shadow-nm-in transform hover:-translate-y-1">
            <dt class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Workspaces</dt>
            <dd class="text-5xl font-black text-indigo-600 transition-transform duration-300">{{ $stats['workspaces_count'] }}</dd>
        </div>
        <div class="bg-nm-bg shadow-nm-out rounded-[2rem] p-8 nm-transition hover:shadow-nm-in transform hover:-translate-y-1">
            <dt class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Total Tasks</dt>
            <dd class="text-5xl font-black text-slate-800 transition-transform duration-300">{{ $stats['total_tasks'] }}</dd>
        </div>
        <div class="bg-nm-bg shadow-nm-out rounded-[2rem] p-8 nm-transition hover:shadow-nm-in transform hover:-translate-y-1 relative overflow-hidden group border border-rose-500/10">
            <div class="absolute inset-0 bg-rose-500/5 translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
            <dt class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 relative z-10">Assigned to You</dt>
            <dd class="text-5xl font-black text-rose-500 transition-transform duration-300 relative z-10">{{ $stats['assigned_pending'] }}</dd>
        </div>
    </div>

    <!-- My Assignments Section -->
    @if($assignedTasks->count() > 0)
    <div class="mb-20 animate-fade-in-up">
        <div class="flex items-center gap-4 mb-10 px-2">
            <h2 class="text-2xl font-black text-slate-800">Tactical Objectives</h2>
            <span class="px-3 py-1 bg-rose-500/10 text-rose-600 text-[10px] font-black uppercase tracking-widest rounded-full">Immediate Action Required</span>
        </div>
        
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($assignedTasks as $task)
                <div class="bg-nm-bg shadow-nm-out rounded-3xl p-6 border border-white/40 flex flex-col justify-between group hover:shadow-nm-in transition-all duration-300">
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-nm-bg shadow-nm-out text-[9px] font-black uppercase tracking-tighter text-indigo-600 rounded-lg">
                                {{ $task->workspace->name }}
                            </span>
                            <span class="text-[10px] font-bold {{ $task->priority === 'High' ? 'text-rose-500' : ($task->priority === 'Medium' ? 'text-amber-500' : 'text-emerald-500') }}">
                                {{ $task->priority }} Priority
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-800 mb-2 leading-tight">{{ $task->title }}</h4>
                        <p class="text-xs text-slate-500 font-medium line-clamp-2 leading-relaxed">
                            {{ $task->description ?? 'No specific briefing provided for this objective.' }}
                        </p>
                    </div>
                    
                    <div class="flex items-center justify-between mt-4">
                        <div class="text-[10px] font-bold text-slate-400 italic">
                            Status: <span class="text-slate-600">{{ $task->status }}</span>
                        </div>
                        <a href="{{ route('workspaces.show', $task->workspace_id) }}" class="text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:translate-x-1 transition-transform">
                            Go to Ecosystem →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Main Grid -->
    <div class="mt-12">
        <div class="flex items-center justify-between mb-10 px-2">
            <h2 class="text-2xl font-black text-slate-800">My Workspaces</h2>
            <a href="{{ route('workspaces.create') }}" class="px-8 py-4 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-sm font-black text-indigo-600 nm-transition transform active:scale-95">
                + New Workspace
            </a>
        </div>
        
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($workspaces as $workspace)
                <div class="bg-nm-bg shadow-nm-out rounded-[2.5rem] p-8 nm-transition hover:shadow-nm-in transform hover:-translate-y-2 group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-600/5 blur-3xl rounded-full -mr-16 -mt-16 group-hover:bg-indigo-600/10 transition-colors"></div>
                    
                    <h3 class="text-xl font-black text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">{{ $workspace->name }}</h3>
                    @if($workspace->started_at || $workspace->ends_at)
                        <div class="flex items-center gap-2 text-slate-400 mb-4">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span class="text-[9px] font-black uppercase tracking-widest">
                                @if($workspace->started_at && $workspace->ends_at)
                                    {{ \Carbon\Carbon::parse($workspace->started_at)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($workspace->ends_at)->format('M d, Y') }}
                                @elseif($workspace->ends_at)
                                    Expires {{ \Carbon\Carbon::parse($workspace->ends_at)->format('M d, Y') }}
                                @endif
                            </span>
                        </div>
                    @endif
                    <p class="text-sm text-slate-500 font-medium line-clamp-2 mb-8 leading-relaxed">
                        {{ $workspace->description ?? 'No strategic brief provided for this workspace.' }}
                    </p>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-slate-200/50">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Operational Tasks</span>
                            <span class="text-lg font-black text-slate-700">{{ $workspace->tasks_count }}</span>
                        </div>
                        <a href="{{ route('workspaces.show', $workspace->id) }}" class="p-3 bg-nm-bg shadow-nm-out rounded-xl text-indigo-600 group-hover:text-white group-hover:bg-indigo-600 group-hover:shadow-none transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 bg-nm-bg shadow-nm-in rounded-[3rem] text-center">
                    <div class="w-20 h-20 mx-auto bg-nm-bg shadow-nm-out rounded-3xl flex items-center justify-center mb-6 opacity-50">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 00-2 2H6a2 2 0 00-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <p class="text-slate-500 font-bold italic">Your ecosystem is silent. Create your first workspace to begin.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
