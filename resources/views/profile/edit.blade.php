@extends('layouts.app')

@section('content')
<div x-data="{ 
    title: '{{ $user->professional_title }}',
    skills: {{ json_encode($user->skills ?? []) }},
    experience: '{{ $user->experience_level ?? 'Mid' }}',
    bio: `{{ $user->bio }}`,
    newSkill: '',
    generatingBio: false,

    addSkill() {
        if (this.newSkill && !this.skills.includes(this.newSkill)) {
            this.skills.push(this.newSkill);
            this.newSkill = '';
        }
    },

    removeSkill(skill) {
        this.skills = this.skills.filter(s => s !== skill);
    },

    async forgeBio() {
        this.generatingBio = true;
        try {
            const res = await fetch('{{ route('profile.generateBio') }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    professional_title: this.title,
                    skills: this.skills,
                    experience_level: this.experience
                })
            });
            const data = await res.json();
            this.bio = data.bio;
        } catch (e) {
            console.error('Bio Forge Failure:', e);
        } finally {
            this.generatingBio = false;
        }
    }
}">

    <header class="page-header text-center">
        <h1 class="page-title">Professional Identity</h1>
        <p class="page-subtitle" style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.1em; font-weight: 800;">Craft Your Tactical Profile</p>
    </header>

    <form action="{{ route('profile.update') }}" method="POST" class="bento-container bento-grid-2">
        @csrf
        @method('PATCH')

        <!-- Main Identity Box (Spans 2 columns) -->
        <div class="bento-box col-span-2">
            <h3 class="card-title mb-4" style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">
                Primary Designation
            </h3>
            <div class="bento-container bento-grid-2">
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div class="form-group mb-0">
                        <label class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Professional Designation</label>
                        <input type="text" name="professional_title" x-model="title" placeholder="e.g. Lead Enterprise Architect" class="form-control">
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Expertise Vector</label>
                        <select name="experience_level" x-model="experience" class="form-control">
                            <option value="Junior">Tactical Specialist (Junior)</option>
                            <option value="Mid">Strategic Consultant (Mid)</option>
                            <option value="Senior">Lead Orchestrator (Senior)</option>
                            <option value="Executive">Executive Director (Executive)</option>
                            <option value="Individual Contributor">Independent Asset (IC)</option>
                        </select>
                    </div>
                </div>

                <!-- Bio Forge -->
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <div class="flex items-center justify-between">
                        <label class="form-label text-muted mb-0" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Strategic Bio</label>
                        <button type="button" @click="forgeBio()" :disabled="generatingBio" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">
                            <span x-show="!generatingBio">Forge Bio</span>
                            <span x-show="generatingBio">Forging...</span>
                        </button>
                    </div>
                    <textarea name="bio" x-model="bio" rows="6" placeholder="Your professional narrative..." class="form-control" style="font-style: italic;"></textarea>
                </div>
            </div>
        </div>

        <!-- Capability Matrix (Skills) -->
        <div class="bento-box col-span-2">
            <h3 class="card-title mb-4" style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">
                Capability Matrix (Skills)
            </h3>

            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="flex gap-4">
                    <input type="text" x-model="newSkill" @keydown.enter.prevent="addSkill" placeholder="Enter tactical skill..." class="form-control flex-1">
                    <button type="button" @click="addSkill" class="btn btn-secondary" style="text-transform: uppercase; letter-spacing: 0.1em;">
                        Incorporate
                    </button>
                </div>

                <div class="flex" style="flex-wrap: wrap; gap: 0.75rem;">
                    <template x-for="skill in skills" :key="skill">
                        <div class="badge badge-primary flex items-center gap-2" style="padding: 0.5rem 1rem; font-size: 0.75rem; border-radius: var(--border-radius-xl);">
                            <span x-text="skill"></span>
                            <input type="hidden" name="skills[]" :value="skill">
                            <button type="button" @click="removeSkill(skill)" style="background: none; border: none; cursor: pointer; color: var(--color-danger);">
                                ✕
                            </button>
                        </div>
                    </template>
                    <template x-if="skills.length === 0">
                        <p class="text-muted" style="font-size: 0.75rem; font-style: italic;">No tactical capabilities defined.</p>
                    </template>
                </div>
            </div>
        </div>

        <div class="col-span-2 text-center mt-4">
            <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem; text-transform: uppercase; letter-spacing: 0.2em;">
                Synchronize Identity
            </button>
        </div>
    </form>
</div>
@endsection
