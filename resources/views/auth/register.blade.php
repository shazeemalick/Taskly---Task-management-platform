@extends('layouts.app')

@section('content')
<div class="flex flex-col justify-center min-h-[80vh] py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="w-24 h-24 mx-auto bg-nm-bg shadow-nm-out rounded-3xl flex items-center justify-center mb-8">
            <span class="text-4xl font-black text-indigo-600 italic">T</span>
        </div>
        <h2 class="text-3xl font-black text-center tracking-tight text-slate-800">Create Account</h2>
        <p class="mt-2 text-center text-sm text-slate-500 font-medium">
            Already have a seat?
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500 underline underline-offset-4">
                Sign in to your legacy
            </a>
        </p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-nm-bg py-10 px-8 shadow-nm-out rounded-[2.5rem] sm:px-12 border border-white/20">
            <form class="space-y-6" action="{{ route('register') }}" method="POST">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-2">Full Name</label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                            class="block w-full px-5 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400">
                    </div>
                    @error('name') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-2">Email Address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="block w-full px-5 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400">
                    </div>
                    @error('email') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-2">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" required 
                            class="block w-full px-5 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400">
                    </div>
                    @error('password') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-2">Confirm Account</label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                            class="block w-full px-5 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-4 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-base font-black text-indigo-600 transition-all duration-300 transform active:scale-[0.98]">
                        Create Legacy →
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
