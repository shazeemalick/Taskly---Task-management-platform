@extends('layouts.app')

@section('content')
<div x-data="{ 
    selectedTask: {{ json_encode($task) }},
    activeTab: 'briefing',
    showEditTask: false,
    workspaceMembers: {{ json_encode($members) }},
    newSubtaskTitle: '',
    newAttachmentLabel: '',
    newAttachmentUrl: '',
    attachmentType: 'link',
    showAssign: false,
    newComment: '',
    uploadingFile: false,
    uploadSuccess: false,

    init() {
        if (window.Echo) {
            window.Echo.private('task.' + this.selectedTask.id)
                .listen('TaskCommentAdded', (e) => {
                    if (!this.selectedTask.comments) this.selectedTask.comments = [];
                    if (!this.selectedTask.comments.find(c => c.id === e.comment.id)) {
                        this.selectedTask.comments.unshift(e.comment);
                    }
                })
                .listen('TaskStatusUpdated', (e) => {
                    this.selectedTask.status = e.newStatus;
                });
        }
    },

    async addSubtask() {
        if (!this.newSubtaskTitle) return;
        const res = await fetch(`/tasks/${this.selectedTask.id}/subtasks`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ title: this.newSubtaskTitle })
        });
        const subtask = await res.json();
        this.selectedTask.sub_tasks.push(subtask);
        this.newSubtaskTitle = '';
    },

    async toggleSubtask(id) {
        const subtask = this.selectedTask.sub_tasks.find(s => s.id === id);
        const newStatus = subtask.status === 'Done' ? 'To Do' : 'Done';
        
        await fetch(`/tasks/${id}/status`, {
            method: 'PATCH',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ status: newStatus })
        });
        
        subtask.status = newStatus;
    },

    selectedFile: null,
    selectedFileName: '',

    handleFileSelect(event) {
        this.selectedFile = event.target.files[0];
        this.selectedFileName = this.selectedFile ? this.selectedFile.name : '';
    },

    async addFileAttachment() {
        if (!this.selectedFile || !this.newAttachmentLabel) return;
        this.uploadingFile = true;
        this.uploadSuccess = false;

        const formData = new FormData();
        formData.append('type', 'file');
        formData.append('label', this.newAttachmentLabel);
        formData.append('file', this.selectedFile);

        try {
            const res = await fetch(`/tasks/${this.selectedTask.id}/attachments`, {
                method: 'POST',
                headers: { 
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: formData
            });
            
            if (res.ok) {
                const attachment = await res.json();
                this.selectedTask.attachments.push(attachment);
                this.newAttachmentLabel = '';
                this.selectedFile = null;
                this.selectedFileName = '';
                
                this.uploadingFile = false;
                this.uploadSuccess = true;
                setTimeout(() => { this.uploadSuccess = false; }, 2000);
            } else {
                this.uploadingFile = false;
                alert('Upload failed. Please check the cloud connection.');
            }
        } catch (e) {
            this.uploadingFile = false;
            alert('Upload error.');
        }
    },

    async addLinkAttachment() {
        if (!this.newAttachmentLabel || !this.newAttachmentUrl) return;
        const res = await fetch(`/tasks/${this.selectedTask.id}/attachments`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ 
                type: 'link', 
                label: this.newAttachmentLabel, 
                url: this.newAttachmentUrl 
            })
        });
        const attachment = await res.json();
        this.selectedTask.attachments.push(attachment);
        this.newAttachmentLabel = '';
        this.newAttachmentUrl = '';
    },

    async toggleAssignment(userId) {
        const isAssigned = this.selectedTask.assignees.some(u => u.id === userId);
        const newUserIds = isAssigned 
            ? this.selectedTask.assignees.filter(u => u.id !== userId).map(u => u.id)
            : [...this.selectedTask.assignees.map(u => u.id), userId];

        await fetch(`/tasks/${this.selectedTask.id}/assignees`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ user_ids: newUserIds })
        });

        if (isAssigned) {
            this.selectedTask.assignees = this.selectedTask.assignees.filter(u => u.id !== userId);
        } else {
            const user = this.workspaceMembers.find(m => m.id === userId);
            this.selectedTask.assignees.push(user);
        }
    },

    async addComment() {
        if (!this.newComment) return;
        const res = await fetch(`/tasks/${this.selectedTask.id}/comments`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ content: this.newComment })
        });
        const comment = await res.json();
        if (!this.selectedTask.comments) this.selectedTask.comments = [];
        this.selectedTask.comments.unshift(comment);
        this.newComment = '';
    }
}" class="bento-container bento-grid-4" style="min-height: 80vh;">

    <!-- Task Sidebar -->
    <aside class="bento-box col-span-1" style="display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem;">
        <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 1rem; margin-bottom: 0.5rem;">
            <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
                <span class="badge badge-primary" x-text="selectedTask.priority"></span>
                <span class="badge badge-success" x-text="selectedTask.status"></span>
            </div>
            <h2 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin: 0; line-height: 1.2;" x-text="selectedTask.title"></h2>
        </div>
        
        <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
            <button @click="activeTab = 'briefing'" :class="activeTab === 'briefing' ? 'active-tab' : 'inactive-tab'" style="text-align: left; padding: 0.75rem; border-radius: var(--border-radius); font-weight: 600; border: none; cursor: pointer; transition: background 0.2s;">
                📝 Strategic Briefing
            </button>
            <button @click="activeTab = 'checkpoints'" :class="activeTab === 'checkpoints' ? 'active-tab' : 'inactive-tab'" style="text-align: left; padding: 0.75rem; border-radius: var(--border-radius); font-weight: 600; border: none; cursor: pointer; transition: background 0.2s;">
                ✅ Checkpoints
            </button>
            <button @click="activeTab = 'assets'" :class="activeTab === 'assets' ? 'active-tab' : 'inactive-tab'" style="text-align: left; padding: 0.75rem; border-radius: var(--border-radius); font-weight: 600; border: none; cursor: pointer; transition: background 0.2s;">
                📎 Assets & Files
            </button>
            <button @click="activeTab = 'discussion'" :class="activeTab === 'discussion' ? 'active-tab' : 'inactive-tab'" style="text-align: left; padding: 0.75rem; border-radius: var(--border-radius); font-weight: 600; border: none; cursor: pointer; transition: background 0.2s;">
                💬 Tactical Discussion
            </button>
            <button @click="activeTab = 'personnel'" :class="activeTab === 'personnel' ? 'active-tab' : 'inactive-tab'" style="text-align: left; padding: 0.75rem; border-radius: var(--border-radius); font-weight: 600; border: none; cursor: pointer; transition: background 0.2s;">
                👥 Personnel & Status
            </button>
        </nav>
        
        <div style="margin-top: auto;">
            <a href="{{ route('workspaces.show', $workspace->id) }}" class="btn btn-secondary" style="width: 100%; text-align: center;">← Ecosystem</a>
        </div>

        <style>
            .active-tab { background: var(--color-primary); color: white; }
            .inactive-tab { background: transparent; color: var(--color-text-main); }
            .inactive-tab:hover { background: var(--color-bg); }
        </style>
    </aside>

    <!-- Main Content Screens -->
    <main class="bento-box col-span-3 lg:col-span-3" style="padding: 2rem;">
        
        <!-- Screen: Briefing -->
        <div x-show="activeTab === 'briefing'" x-cloak>
            <h3 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Strategic Briefing</h3>
            <p style="font-size: 1rem; font-weight: 700; color: var(--color-text-muted); line-height: 1.8; font-style: italic;" x-text="selectedTask.description || 'No specific parameters defined for this mission.'"></p>
            
            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button @click="showEditTask = true" class="btn btn-primary">Edit Parameters</button>
            </div>
        </div>

        <!-- Screen: Checkpoints -->
        <div x-show="activeTab === 'checkpoints'" x-cloak>
            <h3 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Checkpoints</h3>
            
            <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                <template x-for="subtask in selectedTask.sub_tasks" :key="subtask.id">
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background-color: var(--color-bg); border-radius: var(--border-radius-lg); border: 1px solid var(--color-border);">
                        <button @click="toggleSubtask(subtask.id)" style="width: 1.5rem; height: 1.5rem; border-radius: 0.5rem; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; background-color: var(--color-surface); box-shadow: var(--shadow-sm);" :style="subtask.status === 'Done' ? 'background-color: var(--color-success);' : ''">
                            <span x-show="subtask.status === 'Done'" style="color: white; font-size: 0.75rem;">✓</span>
                        </button>
                        <span style="font-size: 1rem; font-weight: 700; color: var(--color-text-main);" :style="subtask.status === 'Done' ? 'text-decoration: line-through; color: var(--color-text-muted);' : ''" x-text="subtask.title"></span>
                    </div>
                </template>
                <template x-if="!selectedTask.sub_tasks || selectedTask.sub_tasks.length === 0">
                    <p style="color: var(--color-text-muted); font-style: italic;">No checkpoints defined.</p>
                </template>
            </div>
            
            <div style="display: flex; gap: 1rem; max-width: 500px;">
                <input type="text" x-model="newSubtaskTitle" @keydown.enter="addSubtask" placeholder="Define new target..." class="form-control" style="margin-bottom: 0;">
                <button @click="addSubtask" class="btn btn-secondary">Add</button>
            </div>
        </div>

        <!-- Screen: Assets -->
        <div x-show="activeTab === 'assets'" x-cloak>
            <h3 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Assets & Files</h3>
            
            <div style="display: flex; flex-direction: column; gap: 1rem; max-width: 600px; margin-bottom: 2rem;">
                <div style="display: flex; gap: 0.5rem;">
                    <button @click="attachmentType = 'link'" class="btn" :class="attachmentType === 'link' ? 'btn-primary' : 'btn-secondary'" style="flex: 1; padding: 0.75rem;">Link</button>
                    <button @click="attachmentType = 'file'" class="btn" :class="attachmentType === 'file' ? 'btn-primary' : 'btn-secondary'" style="flex: 1; padding: 0.75rem;">File</button>
                </div>
                
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <input type="text" x-model="newAttachmentLabel" placeholder="Asset Label" class="form-control" style="margin-bottom: 0; flex: 1;">
                    <template x-if="attachmentType === 'link'">
                        <input type="url" x-model="newAttachmentUrl" placeholder="https://..." class="form-control" style="margin-bottom: 0; flex: 2;">
                    </template>
                    <template x-if="attachmentType === 'file'">
                        <input type="file" @change="handleFileSelect" class="form-control" style="margin-bottom: 0; flex: 2; padding: 0.5rem;">
                    </template>
                </div>
                <button @click="attachmentType === 'link' ? addLinkAttachment() : addFileAttachment()" class="btn btn-primary" :disabled="uploadingFile" style="align-self: flex-start;">
                    <span x-show="!uploadingFile && !uploadSuccess">Upload Asset</span>
                    <span x-show="uploadingFile">Uploading...</span>
                    <span x-show="uploadSuccess">Done ✓</span>
                </button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.5rem; max-width: 600px;">
                <template x-for="asset in selectedTask.attachments" :key="asset.id">
                    <a :href="'/attachments/' + asset.id + '/download'" target="_blank" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background-color: var(--color-bg); border-radius: var(--border-radius-lg); text-decoration: none; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='var(--color-border)'" onmouseout="this.style.backgroundColor='var(--color-bg)'">
                        <span style="font-size: 0.875rem; font-weight: 800; color: var(--color-text-main); text-transform: uppercase;" x-text="asset.label"></span>
                        <span style="font-size: 0.75rem; color: var(--color-primary);" x-text="asset.type"></span>
                    </a>
                </template>
                <template x-if="!selectedTask.attachments || selectedTask.attachments.length === 0">
                    <p style="color: var(--color-text-muted); font-style: italic;">No assets attached.</p>
                </template>
            </div>
        </div>

        <!-- Screen: Tactical Discussion -->
        <div x-show="activeTab === 'discussion'" x-cloak>
            <h3 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Tactical Discussion</h3>
            
            <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                <textarea x-model="newComment" @keydown.enter.prevent="addComment" placeholder="Log tactical thoughts..." class="form-control" style="flex: 1; margin-bottom: 0;"></textarea>
                <button @click="addComment" class="btn btn-primary" :disabled="!newComment">Dispatch</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <template x-for="comment in selectedTask.comments" :key="comment.id">
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        <div style="width: 3rem; height: 3rem; border-radius: 50%; background-color: var(--color-bg); border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 900; color: var(--color-primary); flex-shrink: 0;" x-text="comment.user.name.substring(0,1).toUpperCase()"></div>
                        <div style="flex: 1; background: var(--color-bg); padding: 1.5rem; border-radius: var(--border-radius-lg);">
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                <span style="font-size: 1rem; font-weight: 900; color: var(--color-text-main);" x-text="comment.user.name"></span>
                                <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted);" x-text="new Date(comment.created_at).toLocaleString()"></span>
                            </div>
                            <p style="font-size: 1rem; font-weight: 500; color: var(--color-text-muted); line-height: 1.6; margin: 0;" x-text="comment.content"></p>
                        </div>
                    </div>
                </template>
                <template x-if="!selectedTask.comments || selectedTask.comments.length === 0">
                    <div style="text-align: center; padding: 3rem 0;">
                        <p style="font-size: 1rem; font-weight: 800; color: var(--color-text-muted); font-style: italic;">Frequency quiet. No records found.</p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Screen: Personnel & Status -->
        <div x-show="activeTab === 'personnel'" x-cloak>
            <h3 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Personnel & Status</h3>
            
            <div class="bento-container bento-grid-2">
                <div>
                    <h4 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">Assigned Assets</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                        <template x-for="assignee in selectedTask.assignees" :key="assignee.id">
                            <div class="badge badge-primary" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 2rem;">
                                <span x-text="assignee.name"></span>
                            </div>
                        </template>
                        <template x-if="selectedTask.assignees.length === 0">
                            <p style="color: var(--color-text-muted); font-style: italic;">Unassigned Asset</p>
                        </template>
                    </div>

                    <div style="position: relative;">
                        <button @click="showAssign = !showAssign" class="btn btn-secondary">Manage Assignments</button>
                        <div x-show="showAssign" @click.away="showAssign = false" style="position: absolute; left: 0; top: 100%; margin-top: 0.5rem; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 1rem; padding: 1rem; z-index: 50; box-shadow: var(--shadow-lg); width: 250px;" x-cloak>
                            <template x-for="m in workspaceMembers" :key="m.id">
                                <button @click="toggleAssignment(m.id)" style="display: block; width: 100%; text-align: left; padding: 0.5rem; background: none; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 700; color: var(--color-text-main);">
                                    <span x-text="m.name"></span>
                                    <span x-show="selectedTask.assignees.some(u => u.id === m.id)" style="color: var(--color-primary); float: right;">✓</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">Update Status</h4>
                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <select name="status" class="form-control" style="margin-bottom: 0;">
                                <option value="To Do" {{ $task->status == 'To Do' ? 'selected' : '' }}>To Do</option>
                                <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Done" {{ $task->status == 'Done' ? 'selected' : '' }}>Done</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Task Modal -->
    <div x-show="showEditTask" style="position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 200; display: flex; justify-content: center; align-items: center; padding: 2rem;" x-cloak>
        <div class="bento-box" style="width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; position: relative;" @click.stop>
            <button @click="showEditTask = false" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--color-text-muted);">✕</button>
            
            <h2 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1.5rem;">Update Objective</h2>
            
            <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                @csrf
                @method('PATCH')
                
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Objective Name</label>
                    <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $task->description }}</textarea>
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Priority Level</label>
                    <select name="priority" class="form-control">
                        <option value="Low" {{ $task->priority == 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ $task->priority == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ $task->priority == 'High' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div class="bento-container bento-grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Start Date</label>
                        <input type="date" name="started_at" class="form-control" value="{{ $task->started_at ? $task->started_at->format('Y-m-d') : '' }}">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Due Date</label>
                        <input type="date" name="due_at" class="form-control" value="{{ $task->due_at ? $task->due_at->format('Y-m-d') : '' }}">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
                    <button type="button" @click="showEditTask = false" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
