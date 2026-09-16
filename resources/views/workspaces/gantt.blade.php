@extends('layouts.workspace')

@section('workspace-content')
<div class="bento-container"><div class="bento-box" x-data="{
    ganttMode: 'Day',
    init() {
        const tasks = [
            @foreach($tasks as $task)
            @if($task->due_at)
            {
                id: 'Task-{{ $task->id }}',
                name: '{{ addslashes($task->title) }}',
                start: '{{ \Carbon\Carbon::parse($task->started_at ?? $task->created_at)->format("Y-m-d") }}',
                end: '{{ \Carbon\Carbon::parse($task->due_at)->format("Y-m-d") }}',
                progress: {{ $task->status == 'Done' ? 100 : ($task->status == 'In Progress' ? 50 : 0) }},
                dependencies: '{{ $task->parentTask ? "Task-".$task->parentTask->id : "" }}',
                custom_class: '{{ $task->status == "Done" ? "gantt-done" : ($task->status == "In Progress" ? "gantt-progress" : "gantt-todo") }}'
            },
            @endif
            @endforeach
        ];

        if (tasks.length > 0) {
            this.ganttChart = new Gantt(this.$refs.gantt, tasks, {
                header_height: 50,
                column_width: 30,
                step: 24,
                view_modes: ['Quarter Day', 'Half Day', 'Day', 'Week', 'Month'],
                bar_height: 20,
                bar_corner_radius: 3,
                arrow_curve: 5,
                padding: 18,
                view_mode: this.ganttMode,
                date_format: 'YYYY-MM-DD',
                custom_popup_html: null
            });
            
            this.$watch('ganttMode', value => {
                this.ganttChart.change_view_mode(value);
            });
        }
    },
    exportPDF() {
        html2canvas(this.$refs.ganttContainer).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jspdf.jsPDF({
                orientation: 'landscape',
            });
            const imgProps= pdf.getImageProperties(imgData);
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
            pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
            pdf.save('Gantt-Chart-{{ $workspace->id }}.pdf');
        });
    },
    exportImage() {
        html2canvas(this.$refs.ganttContainer).then(canvas => {
            const link = document.createElement('a');
            link.download = 'Gantt-Chart-{{ $workspace->id }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    }
}">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <h3 style="font-size: 1.5rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin: 0;">Gantt Projection</h3>
            <span class="badge badge-secondary">Timeline Strategy</span>
        </div>
        
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <select x-model="ganttMode" style="background: var(--color-bg); color: var(--color-text-main); border: 1px solid var(--color-border); border-radius: 0.25rem; font-size: 0.875rem; padding: 0.5rem; cursor: pointer;">
                <option value="Day">Day</option>
                <option value="Week">Week</option>
                <option value="Month">Month</option>
            </select>
            <button @click="exportImage()" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Download PNG</button>
            <button @click="exportPDF()" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Download PDF</button>
        </div>
    </div>
    
    <div x-ref="ganttContainer" style="overflow-x: auto; background-color: white; padding: 1rem; border-radius: var(--border-radius-lg);">
        <div x-ref="gantt"></div>
        @if($tasks->whereNotNull('due_at')->isEmpty())
            <p style="font-size: 0.875rem; color: #64748b; text-align: center; font-style: italic;">No objectives with due dates available for Gantt projection.</p>
        @endif
    </div>
</div>
</div>
@endsection
