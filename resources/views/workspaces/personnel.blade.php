@extends('layouts.workspace')

@section('workspace-content')
<div style="display: flex; flex-direction: column; gap: 2rem;">
    <h2 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Personnel & Activity Report</h2>

    <div class="bento-container bento-grid-2">
        <!-- Personnel List -->
        <div>
            <h4 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">Active Personnel</h4>
            
            <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                @foreach($members as $member)
                    <div class="bento-box" style="padding: 1rem; margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 1rem; font-weight: 900; color: var(--color-text-main);">{{ $member->name }}</span>
                            <span class="badge" style="background-color: var(--color-surface); color: var(--color-text-muted);">{{ $member->pivot->role }}</span>
                        </div>
                        <p style="font-size: 0.875rem; font-weight: 500; color: var(--color-text-muted); margin: 0;">{{ $member->email }}</p>
                        <p style="font-size: 0.75rem; font-weight: 500; color: var(--color-text-muted); margin: 0; margin-top: 0.5rem;">Joined: {{ $member->pivot->created_at->format('M d, Y') }}</p>
                    </div>
                @endforeach
            </div>

            <h4 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">Recruitment</h4>
            <div class="bento-box" style="padding: 1.5rem;">
                @if($workspace->pivot->role === 'Manager')
                    <form action="{{ route('workspaces.inviteMember', $workspace->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                        @csrf
                        <div class="form-group mb-0">
                            <label class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Asset Email</label>
                            <input type="email" name="email" required placeholder="target@ecosystem.com" class="form-control" style="padding: 0.75rem; font-size: 0.875rem;">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Designation</label>
                            <select name="role" class="form-control" style="padding: 0.75rem; font-size: 0.875rem;">
                                <option value="Member">Tactical Member</option>
                                <option value="Manager">Executive Manager</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.75rem;">Deploy Recruitment Vector</button>
                    </form>
                @else
                    <div style="text-align: center; padding: 2rem; border: 1px dashed var(--color-border); border-radius: var(--border-radius-lg);">
                        <p style="font-size: 0.875rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase;">Recruitment Restricted</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Activities List -->
        <div>
            <h4 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">Ecosystem Activities</h4>
            <div class="bento-box" style="display: flex; flex-direction: column; gap: 1rem; max-height: 800px; overflow-y: auto; padding: 1.5rem;">
                @forelse($activities as $activity)
                    <div style="background-color: var(--color-bg); padding: 1rem; border-radius: var(--border-radius-lg); border-left: 3px solid var(--color-primary);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.875rem; font-weight: 900; color: var(--color-text-main);">{{ $activity->user->name ?? 'System' }}</span>
                            <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted);">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                        <p style="font-size: 0.875rem; font-weight: 500; color: var(--color-text-muted); margin: 0;">{{ $activity->description }}</p>
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-primary); text-transform: uppercase; margin-top: 0.5rem; display: block;">{{ str_replace('_', ' ', $activity->type) }}</span>
                    </div>
                @empty
                    <p style="font-size: 0.875rem; font-weight: 500; color: var(--color-text-muted); font-style: italic;">No activities logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
