@extends('layouts.workspace')

@section('workspace-content')
<div class="bento-container"><div class="bento-box" x-data="{
    init() {
        const calendarEl = this.$refs.calendar;
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            events: [
                @if($workspace->started_at && $workspace->ends_at)
                {
                    title: 'Project: {{ addslashes($workspace->name) }}',
                    start: '{{ \Carbon\Carbon::parse($workspace->started_at)->format("Y-m-d") }}',
                    end: '{{ \Carbon\Carbon::parse($workspace->ends_at)->addDay()->format("Y-m-d") }}',
                    color: 'var(--color-primary)',
                    allDay: true,
                    display: 'background'
                },
                @endif
                @foreach($tasks as $task)
                @if($task->due_at)
                {
                    title: '{{ addslashes($task->title) }}',
                    start: '{{ \Carbon\Carbon::parse($task->started_at ?? $task->created_at)->format("Y-m-d") }}',
                    end: '{{ \Carbon\Carbon::parse($task->due_at)->addDay()->format("Y-m-d") }}',
                    color: '{{ $task->status == "Done" ? "var(--color-success)" : ($task->status == "In Progress" ? "var(--color-warning)" : "#94a3b8") }}',
                    allDay: true
                },
                @endif
                @endforeach
            ],
            height: 'auto'
        });
        calendar.render();
    }
}">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="font-size: 1.5rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin: 0;">Temporal Calendar</h3>
        <span class="badge badge-secondary">Duration Intelligence</span>
    </div>
    <div x-ref="calendar" style="color: var(--color-text-main); font-family: 'Inter', sans-serif; font-size: 0.875rem;"></div>
</div>
</div>
@endsection
