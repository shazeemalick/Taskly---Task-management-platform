@extends('layouts.app')

@section('content')
<div x-data="{ 
    showEdit: false, 
    showWelcome: ({{ $workspace->welcome_note ? 'true' : 'false' }} && !sessionStorage.getItem('dismissed_welcome_{{ $workspace->id }}')),
    riskData: null,
    loadingRisk: true,
    showRiskAudit: false,
    init() {
        fetch('{{ route('workspaces.risk', $workspace->id) }}')
            .then(res => res.json())
            .then(data => {
                this.riskData = data;
                this.loadingRisk = false;
            });

        if (this.showWelcome) {
            setTimeout(() => {
                this.showWelcome = false;
                sessionStorage.setItem('dismissed_welcome_{{ $workspace->id }}', 'true');
            }, 10000);
        }
    }
}" class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 py-10 relative">

    <!-- AI Risk Assessment Section -->
    <div class="mb-12 animate-fade-in">
        <div class="bg-nm-bg shadow-nm-out rounded-[3rem] p-8 sm:p-10 border border-white/20 relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-nm-bg shadow-nm-out rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-800 italic">Gen AI Risk Assessment</h3>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Autonomous Tactical Audit</p>
                        </div>
                    </div>

                    <div x-show="loadingRisk" class="flex items-center gap-3 py-4">
                        <div class="w-4 h-4 border-2 border-indigo-600/20 border-t-indigo-600 rounded-full animate-spin"></div>
                        <span class="text-xs font-bold text-slate-400 italic">Gathering ecosystem intelligence...</span>
                    </div>

                    <div x-show="!loadingRisk" x-cloak>
                        <div class="flex flex-col md:flex-row md:items-center gap-6">
                            <div class="flex items-start gap-4 flex-1">
                                <span :class="{
                                    'text-rose-500 bg-rose-500/10': riskData?.type === 'Critical',
                                    'text-amber-500 bg-amber-500/10': riskData?.type === 'Warning',
                                    'text-emerald-500 bg-emerald-500/10': riskData?.type === 'Appreciation'
                                }" class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shrink-0" x-text="riskData?.type + ' Alert'"></span>
                                
                                <p class="text-lg font-black text-slate-700 leading-tight" x-text="riskData?.alarm"></p>
                            </div>

                            <button @click="showRiskAudit = true" 
                                class="px-6 py-3 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-xl text-xs font-black text-indigo-600 transition-all transform active:scale-95 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Review Full Audit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-600/5 blur-3xl rounded-full -mr-32 -mt-32"></div>
        </div>
    </div>

    @if($workspace->welcome_note)
    <!-- Welcome Note Snackbar -->
    <div x-show="showWelcome"
        x-transition:enter="ease-out duration-500"
        x-transition:enter-start="opacity-0 translate-y-12"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-12"
        class="fixed bottom-10 right-10 z-[200] w-full max-w-sm"
        x-cloak>
        <div class="bg-nm-bg shadow-[10px_10px_30px_#bebebe,-10px_-10px_30px_#ffffff] rounded-[2.5rem] p-8 border border-white/40 border-l-[10px] border-l-indigo-600 relative overflow-hidden group">
            <div class="absolute -top-4 -right-4 w-16 h-16 bg-indigo-500/5 blur-2xl rounded-full"></div>
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-nm-bg shadow-nm-out rounded-lg text-indigo-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tactical Briefing</span>
                </div>
                <button @click="showWelcome = false; sessionStorage.setItem('dismissed_welcome_{{ $workspace->id }}', 'true')" class="text-slate-400 hover:text-rose-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <p class="text-sm font-bold text-slate-700 italic leading-relaxed">
                "{{ $workspace->welcome_note }}"
            </p>
            
            <div class="mt-4 flex justify-between items-center text-[8px] font-black text-slate-300 uppercase tracking-tighter">
                <span>Auto-clearing in 10s</span>
                <div class="w-16 h-0.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-indigo-600 animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Full AI Risk Audit Modal -->
    <div x-show="showRiskAudit" 
        class="fixed inset-0 z-[120] flex justify-center items-start pt-12 sm:pt-24 px-4 overflow-y-auto"
        style="display: none;">
        
        <!-- Backdrop -->
        <div x-show="showRiskAudit"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="showRiskAudit = false"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity"></div>
    
        <!-- Modal Card -->
        <div x-show="showRiskAudit"
            x-transition:enter="ease-out duration-500"
            x-transition:enter-start="opacity-0 -translate-y-8 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-8 scale-95"
            class="relative bg-nm-bg shadow-[20px_20px_60px_#bebebe,-20px_-20px_60px_#ffffff] rounded-[4rem] w-full max-w-2xl p-10 sm:p-14 border border-white/40 transform transition-all mb-12">
            
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 italic">Strategic AI Audit</h2>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Deep Intelligence Report</p>
                </div>
                <button @click="showRiskAudit = false" class="p-4 bg-nm-bg shadow-nm-out rounded-2xl text-slate-400 hover:text-rose-500 transition-all active:shadow-nm-in">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="space-y-12">
                <div class="p-8 bg-nm-bg shadow-nm-in rounded-[2rem] border-l-8" :class="{
                    'border-rose-500': riskData?.type === 'Critical',
                    'border-amber-500': riskData?.type === 'Warning',
                    'border-emerald-500': riskData?.type === 'Appreciation'
                }">
                    <div class="flex items-center gap-3 mb-2">
                        <span :class="{
                            'text-rose-500 bg-rose-500/10': riskData?.type === 'Critical',
                            'text-amber-500 bg-amber-500/10': riskData?.type === 'Warning',
                            'text-emerald-500 bg-emerald-500/10': riskData?.type === 'Appreciation'
                        }" class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest" x-text="riskData?.type + ' Alert'"></span>
                    </div>
                    <p class="text-xl font-black text-slate-700 italic leading-tight" x-text="riskData?.alarm"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-nm-bg shadow-nm-out rounded-xl text-rose-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            </div>
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Weak Operational Areas</h4>
                        </div>
                        <ul class="space-y-3">
                            <template x-for="area in riskData?.weak_areas" :key="area">
                                <li class="p-4 bg-nm-bg shadow-nm-in rounded-2xl flex items-start gap-3">
                                    <span class="text-rose-500 font-bold mt-0.5">•</span>
                                    <span class="text-sm font-medium text-slate-600 leading-relaxed" x-text="area"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-nm-bg shadow-nm-out rounded-xl text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Tactical Suggestions</h4>
                        </div>
                        <ul class="space-y-3">
                            <template x-for="suggestion in riskData?.suggestions" :key="suggestion">
                                <li class="p-4 bg-nm-bg shadow-nm-out rounded-2xl flex items-start gap-3 border border-indigo-500/10">
                                    <svg class="w-4 h-4 text-indigo-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    <span class="text-sm font-black text-slate-800 leading-relaxed italic" x-text="suggestion"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <div x-show="riskData?.appreciation" class="p-8 bg-nm-bg shadow-nm-out rounded-[2rem] border border-emerald-500/20 relative overflow-hidden group">
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-emerald-500/5 blur-2xl rounded-full transition-transform group-hover:scale-110"></div>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-nm-bg shadow-nm-out rounded-xl text-emerald-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <h4 class="text-xs font-black text-emerald-600 uppercase tracking-widest">Tactical Recognition</h4>
                    </div>
                    <p class="text-sm font-bold text-slate-500 italic leading-relaxed" x-text="riskData?.appreciation"></p>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-200/50 flex justify-end">
                <button @click="showRiskAudit = false" class="px-10 py-4 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-sm font-black text-indigo-600 transition-all transform active:scale-95">
                    Close Strategic Report
                </button>
            </div>
        </div>
    </div>
    <header class="mb-12 flex flex-col md:flex-row md:items-end md:justify-between gap-6">
        <div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-black text-indigo-600 mb-4 hover:translate-x-[-4px] transition-transform duration-300">
                ← Return to Ecosystems
            </a>
            <div class="flex items-center gap-4">
                <h1 class="text-4xl font-black tracking-tight text-slate-800">{{ $workspace->name }}</h1>
                <span class="px-4 py-1.5 rounded-full bg-nm-bg shadow-nm-in text-[10px] font-black text-indigo-600 uppercase tracking-widest">
                    Active Board
                </span>
            </div>
            <p class="mt-3 text-slate-500 font-medium max-w-2xl leading-relaxed">
                {{ $workspace->description ?? 'Strategic coordination for ' . $workspace->name . '.' }}
            </p>
            @if($workspace->started_at || $workspace->ends_at)
                <div class="mt-4 flex items-center gap-3 text-indigo-500/80">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">
                        @if($workspace->started_at && $workspace->ends_at)
                            Operation Window: {{ \Carbon\Carbon::parse($workspace->started_at)->format('F j, Y') }} — {{ \Carbon\Carbon::parse($workspace->ends_at)->format('F j, Y') }}
                        @elseif($workspace->ends_at)
                            Mission Deadline: {{ \Carbon\Carbon::parse($workspace->ends_at)->format('F j, Y') }}
                        @endif
                    </span>
                </div>
            @endif
        </div>
        <div class="flex gap-4">
            @if($workspace->pivot->role === 'Manager')
                <form action="{{ route('workspaces.optimize', $workspace->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-5 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-xs font-black text-indigo-500 flex items-center gap-2 nm-transition transform active:scale-95 group">
                        <svg class="w-4 h-4 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        AI Optimize Workflow
                    </button>
                </form>
                <button @click="showEdit = true" class="p-5 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-slate-400 hover:text-indigo-600 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>
                <a href="{{ route('tasks.create', $workspace->id) }}" class="px-8 py-5 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-sm font-black text-indigo-600 transition-all duration-300">
                    + New Objective
                </a>
            @else
                <div class="px-6 py-5 bg-nm-bg shadow-nm-in rounded-2xl text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                    Tactical Mode Active
                </div>
            @endif
        </div>
    </header>

    <!-- Workspace Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Main Board -->
        <div class="lg:col-span-3 space-y-12">
            <!-- Task Column Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                @foreach(['To Do', 'In Progress', 'Done'] as $status)
                    <div class="space-y-8">
                        <div class="flex items-center justify-between px-2">
                            <h2 class="text-xs font-black {{ $status == 'To Do' ? 'text-slate-400' : ($status == 'In Progress' ? 'text-indigo-400' : 'text-emerald-400') }} uppercase tracking-[0.2em] flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full {{ $status == 'To Do' ? 'bg-slate-300' : ($status == 'In Progress' ? 'bg-indigo-400' : 'bg-emerald-400') }}"></span>
                                {{ $status == 'Done' ? 'Accomplished' : $status }}
                            </h2>
                            <span class="text-xs font-black text-slate-400 px-3 py-1 bg-nm-bg shadow-nm-in rounded-lg">
                                {{ $tasks->where('status', $status)->count() }}
                            </span>
                        </div>
                        
                        <div class="space-y-6">
                            @forelse($tasks->where('status', $status) as $task)
                                <div class="bg-nm-bg shadow-nm-out rounded-3xl p-6 group hover:translate-y-[-4px] transition-all duration-300 relative overflow-hidden">
                                    <div class="flex justify-between items-start mb-4">
                                        <span class="px-3 py-1 rounded-lg bg-nm-bg shadow-nm-in text-[9px] font-black tracking-widest uppercase {{ $task->priority == 'High' ? 'text-rose-500' : ($task->priority == 'Medium' ? 'text-amber-500' : 'text-slate-400') }}">
                                            {{ $task->priority }}
                                        </span>
                                        <div class="flex gap-2">
                                            @php
                                                $isManager = $workspace->pivot->role === 'Manager';
                                                $isAssigned = $task->assigned_to === Auth::id();
                                            @endphp

                                            @if($isManager || $isAssigned)
                                            <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                @if($task->status != 'Done')
                                                    <input type="hidden" name="status" value="{{ $task->status == 'To Do' ? 'In Progress' : 'Done' }}">
                                                    <button type="submit" class="text-slate-400 hover:text-indigo-600 transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                                    </button>
                                                @endif
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                    <h4 class="text-sm font-black text-slate-800 mb-2">{{ $task->title }}</h4>
                                    <p class="text-[11px] text-slate-500 font-medium line-clamp-2 mb-4">{{ $task->description }}</p>
                                    
                                    <div class="pt-4 border-t border-slate-200/50 space-y-3">
                                        @if($task->assignee)
                                            <div class="flex items-center gap-2">
                                                <div class="w-5 h-5 rounded-full bg-indigo-100 flex items-center justify-center text-[8px] font-black text-indigo-600">
                                                    {{ strtoupper(substr($task->assignee->name, 0, 1)) }}
                                                </div>
                                                <span class="text-[10px] font-bold text-slate-600 truncate">{{ $task->assignee->name }}</span>
                                            </div>
                                        @endif

                                        @if($task->started_at || $task->due_at)
                                            <div class="flex items-center gap-2 text-slate-400">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                <span class="text-[9px] font-black uppercase tracking-tighter">
                                                    @if($task->started_at && $task->due_at)
                                                        {{ \Carbon\Carbon::parse($task->started_at)->format('M d') }} - {{ \Carbon\Carbon::parse($task->due_at)->format('M d') }}
                                                    @elseif($task->due_at)
                                                        Due {{ \Carbon\Carbon::parse($task->due_at)->format('M d') }}
                                                    @endif
                                                </span>
                                            </div>
                                        @endif

                                        @if($task->parentTask)
                                            <div class="flex items-center gap-2 text-indigo-400">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                                <span class="text-[9px] font-black uppercase tracking-tighter truncate">Linked to {{ $task->parentTask->title }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="bg-nm-bg shadow-nm-in rounded-[2rem] p-6 text-center border-2 border-dashed border-slate-200/50">
                                    <p class="text-[10px] font-bold text-slate-400 italic">No objectives.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Sidebar (1/4 on large screens) -->
        <div class="space-y-12">
            <!-- AI Insight -->
            <section class="bg-nm-bg shadow-nm-out rounded-[2.5rem] p-8 relative overflow-hidden group">
                <div class="absolute -top-4 -right-4 w-20 h-20 bg-indigo-500/10 blur-2xl rounded-full"></div>
                <h3 class="text-xs font-black text-indigo-500 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    AI Insight
                </h3>
                <p class="text-sm font-bold text-slate-700 italic leading-relaxed">
                    "{{ $aiInsight }}"
                </p>
                <div class="mt-4 flex justify-end">
                    <span class="text-[8px] font-black text-slate-300 uppercase tracking-tighter">Powered by Gemini 1.5 Flash</span>
                </div>
            </section>

            <!-- Personnel Recruitment -->
            <section class="bg-nm-bg shadow-nm-out rounded-[2.5rem] p-8">
                <h3 class="text-lg font-black text-slate-800 mb-6 italic">Personnel Recruitment</h3>
                @if($workspace->pivot->role === 'Manager')
                    <form action="{{ route('workspaces.inviteMember', $workspace->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Asset Email</label>
                                <input type="email" name="email" required placeholder="target@ecosystem.com" 
                                    class="block w-full px-4 py-3 bg-nm-bg border-none rounded-xl shadow-nm-in text-slate-700 font-bold text-xs focus:ring-2 focus:ring-indigo-500/20">
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Designation</label>
                                <select name="role" class="block w-full px-4 py-3 bg-nm-bg border-none rounded-xl shadow-nm-in text-slate-700 font-bold text-xs focus:ring-2 focus:ring-indigo-500/20">
                                    <option value="Member">Tactical Member</option>
                                    <option value="Manager">Executive Manager</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-xl text-xs font-black text-indigo-600 transition-all duration-300 transform active:scale-95">
                            Deploy Recruitment Vector
                        </button>
                    </form>
                @else
                    <div class="p-6 bg-nm-bg shadow-nm-in rounded-2xl text-center">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Recruitment Restricted</p>
                    </div>
                @endif

                <div class="mt-8 pt-8 border-t border-slate-200/50 space-y-4">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Active Assets</p>
                    <div class="space-y-3">
                        @foreach($members as $member)
                            <div class="flex items-center justify-between p-3 bg-nm-bg shadow-nm-in rounded-xl">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <div class="w-8 h-8 rounded-full bg-nm-bg shadow-nm-out flex items-center justify-center text-[10px] font-black {{ $member->pivot->role === 'Manager' ? 'text-indigo-600' : 'text-slate-500' }}">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>
                                    <div class="overflow-hidden">
                                        <p class="text-xs font-black text-slate-800 truncate">{{ $member->name }}</p>
                                        <p class="text-[9px] font-bold text-slate-400 truncate">{{ $member->pivot->role }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($invites->count() > 0)
                    <div class="mt-8 pt-8 border-t border-slate-200/50 space-y-4">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pending Vectors</p>
                        @foreach($invites as $invite)
                            <div class="flex items-center justify-between p-3 bg-nm-bg shadow-nm-in rounded-xl overflow-hidden">
                                <span class="text-[10px] font-bold text-slate-400 truncate mr-2">{{ $invite->token }}</span>
                                <button onclick="navigator.clipboard.writeText('{{ route('workspaces.join', ['token' => $invite->token]) }}')" 
                                    class="flex-shrink-0 text-indigo-500 hover:text-indigo-600 p-2 bg-nm-bg shadow-nm-out rounded-lg active:shadow-nm-in transition-all">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" /></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    <!-- Edit Modal -->
    <div x-show="showEdit" 
        class="fixed inset-0 z-[100] flex justify-center items-start pt-12 sm:pt-24 px-4 overflow-y-auto"
        style="display: none;">
        
        <!-- Backdrop -->
        <div x-show="showEdit"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="showEdit = false"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity"></div>
 
        <!-- Modal Card -->
        <div x-show="showEdit"
            x-transition:enter="ease-out duration-500"
            x-transition:enter-start="opacity-0 -translate-y-8 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-8 scale-95"
            class="relative bg-nm-bg shadow-[20px_20px_60px_#bebebe,-20px_-20px_60px_#ffffff] rounded-[4rem] w-full max-w-2xl p-10 sm:p-14 border border-white/40 transform transition-all mb-12">
            
            <div class="flex items-center justify-between mb-10">
                <h2 class="text-2xl font-black text-slate-800 italic">Modify Ecosystem</h2>
                <button @click="showEdit = false" class="p-3 bg-nm-bg shadow-nm-out rounded-xl text-slate-400 hover:text-rose-500 transition-all active:shadow-nm-in">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form action="{{ route('workspaces.update', $workspace->id) }}" method="POST" class="space-y-8">
                @csrf @method('PATCH')
                
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Ecosystem Designation</label>
                    <input type="text" name="name" value="{{ $workspace->name }}" required
                        class="block w-full px-6 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold">
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Strategic Briefing</label>
                    <textarea name="description" rows="3" 
                        class="block w-full px-6 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium">{{ $workspace->description }}</textarea>
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tactical Welcome Note (Pop-up for Members)</label>
                    <textarea name="welcome_note" rows="4" 
                        class="block w-full px-6 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium italic"
                        placeholder="Brief your team as they enter...">{{ $workspace->welcome_note }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Start Date</label>
                        <input type="date" name="started_at" value="{{ $workspace->started_at ? \Carbon\Carbon::parse($workspace->started_at)->format('Y-m-d') : '' }}"
                            class="block w-full px-4 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in text-slate-700 font-bold text-xs">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">End Date</label>
                        <input type="date" name="ends_at" value="{{ $workspace->ends_at ? \Carbon\Carbon::parse($workspace->ends_at)->format('Y-m-d') : '' }}"
                            class="block w-full px-4 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in text-slate-700 font-bold text-xs">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-5 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-sm font-black text-indigo-600 transition-all transform active:scale-95">
                        Update Strategic Parameters →
                    </button>
                    <button type="button" @click="showEdit = false" class="w-full mt-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
                        Cancel adjustments
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
