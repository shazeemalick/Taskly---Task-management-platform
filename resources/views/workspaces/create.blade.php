@extends('layouts.app')

@section('content')
<div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 py-10">
    <header class="mb-12">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-black text-indigo-600 mb-6 hover:translate-x-[-4px] transition-transform duration-300">
            ← Back to Dashboard
        </a>
        <h1 class="text-4xl font-black tracking-tight text-slate-800">New Ecosystem</h1>
        <p class="mt-2 text-slate-500 font-medium">Define the boundaries of your next great undertaking.</p>
    </header>

    <div class="max-w-2xl">
        <div class="bg-nm-bg shadow-nm-out rounded-[2.5rem] p-10 border border-white/20">
            <form action="{{ route('workspaces.store') }}" method="POST" class="space-y-10">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Workspace Name</label>
                    <div class="mt-1">
                        <input type="text" name="name" id="name" required value="{{ old('name') }}"
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold placeholder-slate-400"
                            placeholder="e.g. Project Phoenix">
                    </div>
                    @error('name') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Mission Briefing (Optional)</label>
                    <div class="mt-1">
                        <textarea name="description" id="description" rows="4" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400"
                            placeholder="Detail the objectives and vision..."></textarea>
                    </div>
                    @error('description') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="started_at" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Operation Start</label>
                        <input type="date" name="started_at" id="started_at" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold text-sm">
                    </div>

                    <div>
                        <label for="ends_at" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-3">Operation End</label>
                        <input type="date" name="ends_at" id="ends_at" 
                            class="block w-full px-6 py-5 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-bold text-sm">
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" 
                        class="px-10 py-5 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-base font-black text-indigo-600 transition-all duration-300 transform active:scale-95">
                        Initialize Ecosystem →
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
