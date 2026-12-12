@extends('layouts.app')

@section('title', 'Sign In — TaskFlow')

@section('content')
<div class="auth-shell">
    <div class="auth-brand-panel">
        <div>
            <div style="display:flex;align-items:center;gap:0.65rem;font-weight:700;font-size:1.25rem;">
                <span class="brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                <span>TaskFlow</span>
            </div>
            <h2 style="font-size:2rem;line-height:1.2;margin:2.5rem 0 0.75rem;">Organize your work with clarity and speed.</h2>
            <p style="color:#cbd5e1;margin:0;max-width:400px;">Track daily tasks, monitor deadlines, and keep every project moving forward in one focused workspace.</p>
            <ul class="auth-feature-list">
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Real-time task progress &amp; overdue tracking</span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Instant search and status filtering</span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Private, user-scoped workspace &amp; REST API</span>
                </li>
            </ul>
        </div>
        <div style="color:#94a3b8;font-size:0.82rem;">TaskFlow Workspace</div>
    </div>

    <div class="auth-form-panel">
        <div class="auth-card">
            <div style="margin-bottom:1.5rem;">
                <h1 style="margin:0 0 0.35rem;font-size:1.4rem;font-weight:700;">Welcome back</h1>
                <p style="margin:0;color:var(--tf-muted);font-size:0.875rem;">Sign in to continue to your TaskFlow dashboard</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="you@example.com"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            required
                        >
                        <button
                            class="btn btn-outline password-toggle-btn"
                            type="button"
                            data-target="password"
                            aria-label="Show password"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="display:flex;align-items:center;gap:0.5rem;">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" style="font-size:0.85rem;color:var(--tf-muted);cursor:pointer;">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <hr style="margin:1.5rem 0;">
            <p style="text-align:center;margin:0;font-size:0.85rem;color:var(--tf-muted);">
                Don't have an account?
                <a href="{{ route('register') }}" style="font-weight:600;">Create one</a>
            </p>
        </div>
    </div>
</div>
@endsection
