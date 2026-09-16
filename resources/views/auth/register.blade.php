@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div style="text-align: center; margin-bottom: 2rem;">
        <div style="width: 4rem; height: 4rem; background-color: var(--color-surface); box-shadow: var(--shadow-md); border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; border: 1px solid var(--color-border);">
            <span style="font-size: 2rem; font-weight: 900; color: var(--color-primary); font-style: italic;">T</span>
        </div>
        <h2 style="font-size: 1.875rem; font-weight: 900; color: var(--color-text-main);">Create Account</h2>
        <p style="margin-top: 0.5rem; color: var(--color-text-muted); font-size: 0.875rem;">
            Already have a seat?
            <a href="{{ route('login') }}" style="color: var(--color-primary); font-weight: 700; text-decoration: underline;">
                Sign in to your legacy
            </a>
        </p>
    </div>

    <div class="bento-box">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Full Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}" class="form-control">
                @error('name') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Email Address</label>
                <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="form-control">
                @error('email') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Password</label>
                <input id="password" name="password" type="password" required class="form-control">
                @error('password') <p class="text-danger mt-2" style="font-size: 0.75rem; font-weight: 700;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label text-muted" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.75rem;">Confirm Account</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="form-control">
            </div>

            <div class="mt-8">
                <button type="submit" class="btn btn-primary w-full">Create Legacy →</button>
            </div>
        </form>
    </div>
</div>
@endsection
