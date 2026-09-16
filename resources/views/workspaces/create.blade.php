@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <header class="page-header">
        <a href="{{ route('dashboard') }}" style="display: inline-block; margin-bottom: 1rem; font-size: 0.875rem; font-weight: 800; color: var(--color-primary);">
            ← Back to Dashboard
        </a>
        <h1 class="page-title">New Ecosystem</h1>
        <p class="page-subtitle">Define the boundaries of your next great undertaking.</p>
    </header>

    <div class="bento-box">
        <form action="{{ route('workspaces.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Workspace Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}" class="form-control" placeholder="e.g. Project Phoenix">
                @error('name') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Mission Briefing (Optional)</label>
                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Detail the objectives and vision..."></textarea>
                @error('description') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="bento-container bento-grid-3" style="grid-template-columns: 1fr 1fr; margin-bottom: 1.5rem;">
                <div class="form-group mb-0">
                    <label for="started_at" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Operation Start</label>
                    <input type="date" name="started_at" id="started_at" class="form-control">
                </div>

                <div class="form-group mb-0">
                    <label for="ends_at" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Operation End</label>
                    <input type="date" name="ends_at" id="ends_at" class="form-control">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem;">
                    Initialize Ecosystem →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
