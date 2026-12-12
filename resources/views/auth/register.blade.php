@extends('layouts.app')

@section('title', 'Create Account — TaskFlow')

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
            <h2 style="font-size:2rem;line-height:1.2;margin:2.5rem 0 0.75rem;">Start managing tasks like a modern team.</h2>
            <p style="color:#cbd5e1;margin:0;max-width:400px;">Create your free account in seconds and get instant access to your personal task dashboard.</p>
            <ul class="auth-feature-list">
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Clean, distraction-free task workflow</span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Secure password hashing &amp; session protection</span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Responsive on desktop, tablet, and mobile</span>
                </li>
            </ul>
        </div>
        <div style="color:#94a3b8;font-size:0.82rem;">TaskFlow Workspace</div>
    </div>

    <div class="auth-form-panel">
        <div class="auth-card">
            <div style="margin-bottom:1.5rem;">
                <h1 style="margin:0 0 0.35rem;font-size:1.4rem;font-weight:700;">Create your account</h1>
                <p style="margin:0;color:var(--tf-muted);font-size:0.875rem;">Get started with your personal TaskFlow workspace</p>
            </div>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Jane Doe"
                        required
                        autofocus
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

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
                            placeholder="Minimum 8 characters"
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

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter your password"
                            required
                        >
                        <button
                            class="btn btn-outline password-toggle-btn"
                            type="button"
                            data-target="password_confirmation"
                            aria-label="Show password"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <hr style="margin:1.5rem 0;">
            <p style="text-align:center;margin:0;font-size:0.85rem;color:var(--tf-muted);">
                Already have an account?
                <a href="{{ route('login') }}" style="font-weight:600;">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
