@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <header class="page-header">
        <a href="{{ route('workspaces.show', $workspace->id) }}" style="display: inline-block; margin-bottom: 1rem; font-size: 0.875rem; font-weight: 800; color: var(--color-primary);">
            ← Back to {{ $workspace->name }}
        </a>
        <h1 class="page-title">Deploy Objective</h1>
        <p class="page-subtitle">Assign a new mission to the {{ $workspace->name }} ecosystem.</p>
    </header>

    <div class="bento-box">
        <form action="{{ route('tasks.store', $workspace->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
            @csrf
            <div class="form-group mb-0">
                <label for="title" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Objective Title</label>
                <input type="text" name="title" id="title" required value="{{ old('title') }}" class="form-control" placeholder="e.g. Implement Neural Engine">
                @error('title') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group mb-0">
                <label for="description" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Mission Details</label>
                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Describe the technical requirements..."></textarea>
            </div>

            <div>
                <label class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem; display: block; margin-bottom: 0.5rem;">Priority Level</label>
                <div class="grid-4" style="grid-template-columns: repeat(4, 1fr);">
                    <label class="relative cursor-pointer group" style="display: block;">
                        <input type="radio" name="priority" value="" class="peer sr-only" checked style="display: none;">
                        <div class="badge" style="display: block; text-align: center; padding: 0.75rem; border-radius: var(--border-radius-lg); background-color: var(--color-surface); box-shadow: var(--shadow-sm); transition: all 0.2s;">
                            AI Auto
                        </div>
                    </label>
                    @foreach(['Low', 'Medium', 'High'] as $p)
                        <label class="relative cursor-pointer group" style="display: block;">
                            <input type="radio" name="priority" value="{{ $p }}" class="peer sr-only" style="display: none;">
                            <div class="badge" style="display: block; text-align: center; padding: 0.75rem; border-radius: var(--border-radius-lg); background-color: var(--color-surface); box-shadow: var(--shadow-sm); transition: all 0.2s;">
                                {{ $p }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="bento-container bento-grid-2" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group mb-0">
                    <label for="assigned_to" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Assign Personnel</label>
                    <select name="assigned_to" id="assigned_to" class="form-control">
                        <option value="">Unassigned</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->pivot->role }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-0">
                    <label for="depends_on" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Depends On</label>
                    <select name="depends_on" id="depends_on" class="form-control">
                        <option value="">No Dependency</option>
                        @foreach($tasks as $t)
                            <option value="{{ $t->id }}">#{{ $t->id }} - {{ $t->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="bento-container bento-grid-2" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group mb-0">
                    <label for="started_at" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Start Date</label>
                    <input type="date" name="started_at" id="started_at" class="form-control">
                </div>

                <div class="form-group mb-0">
                    <label for="due_at" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Due Date</label>
                    <input type="date" name="due_at" id="due_at" class="form-control">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem;">
                    Deploy Objective →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
