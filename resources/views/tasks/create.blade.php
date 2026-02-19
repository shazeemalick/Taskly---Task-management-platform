@extends('layouts.app')

@section('content')
<div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 py-10">
    <header class="mb-12">
        <a href="{{ route('workspaces.show', $workspace->id) }}" class="inline-flex items-center text-sm font-black text-indigo-600 mb-6 hover:translate-x-[-4px] transition-transform duration-300">
            ← Back to {{ $workspace->name }}
        </a>
        <h1 class="text-4xl font-black tracking-tight text-slate-800">Deploy Objective</h1>
        <p class="mt-2 text-slate-500 font-medium">Assign a new mission to the {{ $workspace->name }} ecosystem.</p>
    </header>

    <div class="max-w-2xl">
        <div class="bg-nm-bg shadow-nm-out rounded-[2.5rem] p-10 border border-white/20">
            <form action="{{ route('tasks.store', $workspace->id) }}" method="POST" class="space-y-10">
                @csrf
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Objective Title</label>
                    <input type="text" name="title" id="title" required value="{{ old('title') }}"
                        class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold placeholder-slate-400"
                        placeholder="e.g. Implement Neural Engine">
                    @error('title') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Mission Details</label>
                    <textarea name="description" id="description" rows="4" 
                        class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400"
                        placeholder="Describe the technical requirements..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Priority Level</label>
                    <div class="grid grid-cols-4 gap-4">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="priority" value="" class="peer sr-only" checked>
                            <div class="px-2 py-4 text-center bg-nm-bg shadow-nm-out rounded-xl text-[10px] font-black text-indigo-600 peer-checked:shadow-nm-in transition-all group-hover:bg-slate-50">
                                AI Auto
                            </div>
                        </label>
                        @foreach(['Low', 'Medium', 'High'] as $p)
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="priority" value="{{ $p }}" class="peer sr-only">
                                <div class="px-2 py-4 text-center bg-nm-bg shadow-nm-out rounded-xl text-[10px] font-black text-slate-500 peer-checked:shadow-nm-in peer-checked:text-indigo-600 transition-all group-hover:bg-slate-50">
                                    {{ $p }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="assigned_to" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Assign Personnel</label>
                        <select name="assigned_to" id="assigned_to" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold text-sm">
                            <option value="">Unassigned</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->pivot->role }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="depends_on" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Depends On</label>
                        <select name="depends_on" id="depends_on" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold text-sm">
                            <option value="">No Dependency</option>
                            @foreach($tasks as $t)
                                <option value="{{ $t->id }}">#{{ $t->id }} - {{ $t->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="started_at" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Start Date</label>
                        <input type="date" name="started_at" id="started_at" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold text-sm">
                    </div>

                    <div>
                        <label for="due_at" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Due Date</label>
                        <input type="date" name="due_at" id="due_at" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold text-sm">
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" 
                        class="px-10 py-5 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-base font-black text-indigo-600 transition-all duration-300 transform active:scale-95">
                        Deploy Objective →
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
