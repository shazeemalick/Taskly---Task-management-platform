@extends('layouts.app')

@section('content')
<div class="flex flex-col justify-center min-h-[80vh] py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="w-24 h-24 mx-auto bg-nm-bg shadow-nm-out rounded-3xl flex items-center justify-center mb-8">
            <span class="text-4xl font-black text-indigo-600 italic">T</span>
        </div>
        <h2 class="text-3xl font-black text-center tracking-tight text-slate-800">Welcome Back</h2>
        <p class="mt-2 text-center text-sm text-slate-500 font-medium">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-500 underline underline-offset-4">
                Start your legacy here
            </a>
        </p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-nm-bg py-10 px-8 shadow-nm-out rounded-[2.5rem] sm:px-12 border border-white/20">
            <form class="space-y-8" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-2">Email Address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            class="block w-full px-5 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400">
                    </div>
                    @error('email') <p class="mt-3 text-xs font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 mb-2">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="block w-full px-5 py-4 bg-nm-bg border-none rounded-2xl shadow-nm-in focus:ring-2 focus:ring-indigo-500/20 text-slate-700 font-medium placeholder-slate-400">
                    </div>
                </div>

                <div class="flex items-center justify-between px-1">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" 
                            class="h-5 w-5 bg-nm-bg shadow-nm-out rounded-lg border-none text-indigo-600 focus:ring-offset-nm-bg transition-all duration-300">
                        <label for="remember_me" class="ml-3 block text-sm font-bold text-slate-600">Remember me</label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-bold text-indigo-600/70 hover:text-indigo-600 transition-colors">Forgot?</a>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-4 bg-nm-bg shadow-nm-out hover:shadow-nm-in rounded-2xl text-base font-black text-indigo-600 transition-all duration-300 transform active:scale-[0.98]">
                        Sign In →
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
