@extends('layouts.workspace')

@section('workspace-content')
<div x-data="{
    count: 3,
    instruction: '',
    generating: false,
    generatedTasks: [],
    deploying: false,
    
    async generateTasks() {
        if (this.generating || this.count < 1 || this.count > 10) return;
        this.generating = true;
        this.generatedTasks = [];
        
        try {
            const res = await fetch('{{ route('workspaces.tactical.generate', $workspace->id) }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({ count: this.count, instruction: this.instruction })
            });
            const data = await res.json();
            if (Array.isArray(data)) {
                this.generatedTasks = data.map(t => ({ ...t, selected: true }));
            }
        } catch (e) {
            console.error('Generation Failed', e);
        } finally {
            this.generating = false;
        }
    },
    
    get selectedCount() {
        return this.generatedTasks.filter(t => t.selected).length;
    },
    
    async deploySelected() {
        const selected = this.generatedTasks.filter(t => t.selected);
        if (selected.length === 0 || this.deploying) return;
        
        this.deploying = true;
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
                window.location.href = '{{ route('workspaces.show', $workspace->id) }}';
            }
        } finally {
            this.deploying = false;
        }
    }
}">

    <div class="bento-box" style="margin-bottom: 2rem;">
        <h2 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 0.5rem;">Generate Tactical Objectives</h2>
        <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 1.5rem;">Leverage AI to construct new objectives based on the ecosystem's history and current state.</p>
        
        <div style="display: flex; gap: 1rem; align-items: flex-end; max-width: 400px;">
            <div style="flex-grow: 1;">
                <label class="form-label" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: var(--color-text-muted);">Number of Tasks</label>
                <input type="number" x-model.number="count" min="1" max="10" class="form-control" style="margin-bottom: 0;">
            </div>
            <div style="flex-grow: 3;">
                <label class="form-label" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: var(--color-text-muted);">Instructional Description</label>
                <input type="text" x-model="instruction" class="form-control" placeholder="E.g., Focus on backend API tasks" style="margin-bottom: 0;">
            </div>
            <button @click="generateTasks()" class="btn btn-primary" :disabled="generating">
                <span x-show="!generating">Initialize AI Core</span>
                <span x-show="generating">Synthesizing...</span>
            </button>
        </div>
    </div>

    <template x-if="generating">
        <div class="bento-box" style="text-align: center; padding: 4rem 2rem;">
            <div class="spinner" style="margin: 0 auto 1rem; width: 40px; height: 40px; border: 4px solid var(--color-border); border-top: 4px solid var(--color-primary); border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--color-text-main);">Analyzing Ecosystem History...</h3>
            <p style="color: var(--color-text-muted); font-size: 0.875rem;">Generating high-impact strategic vectors.</p>
            <style>@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }</style>
        </div>
    </template>

    <div x-show="!generating && generatedTasks.length > 0" class="bento-container bento-grid-2" style="margin-bottom: 2rem;" x-cloak>
        <template x-for="(task, index) in generatedTasks" :key="index">
            <div class="bento-box" style="display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid var(--color-primary);">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                        <input type="checkbox" x-model="task.selected" style="accent-color: var(--color-primary); width: 1.25rem; height: 1.25rem; cursor: pointer;">
                        <span class="badge" :class="task.priority === 'High' ? 'badge-danger' : (task.priority === 'Medium' ? 'badge-warning' : 'badge-primary')" x-text="task.priority"></span>
                    </div>
                    <h4 style="font-size: 1.1rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 0.5rem;" x-text="task.title"></h4>
                    <p style="font-size: 0.875rem; font-weight: 500; color: var(--color-text-muted); line-height: 1.5; margin-bottom: 1rem;" x-text="task.description"></p>
                </div>
            </div>
        </template>
    </div>

    <div x-show="!generating && generatedTasks.length > 0" style="display: flex; justify-content: flex-end;" x-cloak>
        <button @click="deploySelected()" class="btn btn-primary" :disabled="selectedCount === 0 || deploying" style="padding: 1rem 2rem; font-size: 1rem;">
            <span x-text="deploying ? 'Deploying...' : `Deploy ${selectedCount} Selected Objectives`"></span>
        </button>
    </div>

</div>
@endsection
