@extends('layouts.workspace')

@section('workspace-content')
<div class="bento-box" style="max-width: 600px; margin: 0 auto;">
    <h2 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Workspace Setting</h2>

    @if($workspace->pivot->role === 'Manager')
        <form action="{{ route('workspaces.update', $workspace->id) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="form-group">
                <label class="form-label" for="name">Ecosystem Designation</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ $workspace->name }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Strategic Objective</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ $workspace->description }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="welcome_note">Tactical Briefing (Welcome Note)</label>
                <textarea id="welcome_note" name="welcome_note" class="form-control" rows="2">{{ $workspace->welcome_note }}</textarea>
                <small class="text-muted" style="display: block; margin-top: 0.25rem;">Displayed to personnel upon entry.</small>
            </div>

            <div class="bento-container bento-grid-2">
                <div class="form-group">
                    <label class="form-label" for="started_at">Commencement Date</label>
                    <input type="date" id="started_at" name="started_at" class="form-control" value="{{ $workspace->started_at ? \Carbon\Carbon::parse($workspace->started_at)->format('Y-m-d') : '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="ends_at">Target Deadline</label>
                    <input type="date" id="ends_at" name="ends_at" class="form-control" value="{{ $workspace->ends_at ? \Carbon\Carbon::parse($workspace->ends_at)->format('Y-m-d') : '' }}">
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Parameters</button>
            </div>
        </form>
    @else
        <div style="text-align: center; padding: 2rem; border: 2px dashed var(--color-border); border-radius: var(--border-radius-lg);">
            <p style="font-size: 1rem; font-weight: 800; color: var(--color-text-muted); font-style: italic;">
                Operational security: Only Managers can update strategic boundaries.
            </p>
        </div>
    @endif
</div>
@endsection
