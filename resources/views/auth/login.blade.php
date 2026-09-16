@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div style="text-align: center; margin-bottom: 2rem;">
        <div style="width: 4rem; height: 4rem; background-color: var(--color-surface); box-shadow: var(--shadow-md); border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; border: 1px solid var(--color-border);">
            <span style="font-size: 2rem; font-weight: 900; color: var(--color-primary); font-style: italic;">T</span>
        </div>
        <h2 style="font-size: 1.875rem; font-weight: 900; color: var(--color-text-main);">Welcome Back</h2>
        <p style="margin-top: 0.5rem; color: var(--color-text-muted); font-size: 0.875rem;">
            Don't have an account?
            <a href="{{ route('register') }}" style="color: var(--color-primary); font-weight: 700; text-decoration: underline;">
                Start your legacy here
            </a>
        </p>
    </div>

    <div class="bento-box">
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Email Address</label>
                <input id="email" name="email" type="email" autocomplete="email" required class="form-control">
                @error('email') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="form-control">
            </div>

            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <input id="remember_me" name="remember" type="checkbox" style="width: 1rem; height: 1rem; accent-color: var(--color-primary);">
                    <label for="remember_me" style="font-size: 0.875rem; font-weight: 700; color: var(--color-text-main);">Remember me</label>
                </div>
                <a href="#" style="font-size: 0.875rem; font-weight: 700; color: var(--color-text-muted);">Forgot?</a>
            </div>

            <div class="mt-8">
                <button type="submit" class="btn btn-primary w-full">Sign In →</button>
            </div>
        </form>
    </div>
</div>
@endsection
