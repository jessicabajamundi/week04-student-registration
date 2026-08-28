@extends('layouts.app')

@section('title', 'Forgot Password')

@section('styles')
<style>
    .recovery-wrapper-card {
        background: #ffffff;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        max-width: 520px;
        margin: 1.5rem auto;
    }

    .recovery-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
        padding: 2.25rem 2rem;
        color: white;
        text-align: center;
    }

    .recovery-icon-avatar {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin: 0 auto 1rem auto;
        color: #38bdf8;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .recovery-header h1 {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        margin-bottom: 0.35rem;
    }

    .recovery-header p {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.8);
    }

    .recovery-body {
        padding: 2.25rem;
    }

    .recovery-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .recovery-label {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--gray-700);
    }

    .recovery-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .recovery-input-icon {
        position: absolute;
        left: 1rem;
        color: var(--gray-400);
        font-size: 1rem;
        pointer-events: none;
    }

    .recovery-control {
        width: 100%;
        padding: 0.85rem 1rem 0.85rem 2.85rem;
        font-size: 0.95rem;
        font-family: inherit;
        color: var(--gray-900);
        background-color: var(--gray-50);
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        outline: none;
        transition: all 0.2s ease;
    }

    .recovery-control:focus {
        background-color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
    }

    .recovery-control.is-invalid {
        border-color: var(--danger);
        background-color: #fffafa;
    }

    .recovery-submit-btn {
        width: 100%;
        padding: 0.875rem;
        font-size: 1rem;
        font-weight: 700;
        color: white;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        border: none;
        border-radius: var(--radius-md);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
        margin-top: 0.75rem;
    }

    .recovery-submit-btn:hover {
        background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.4);
        transform: translateY(-1px);
    }

    .recovery-footer-note {
        text-align: center;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--gray-100);
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    .recovery-footer-note a {
        color: var(--primary);
        font-weight: 700;
        text-decoration: none;
    }

    .recovery-footer-note a:hover {
        text-decoration: underline;
    }
</style>
@endsection

@section('content')
<div class="recovery-wrapper-card">
    <div class="recovery-header">
        <div class="recovery-icon-avatar">
            <i class="fa-solid fa-key"></i>
        </div>
        <h1>Reset Password</h1>
        <p>Verify your student identity to set a new account password.</p>
    </div>

    <div class="recovery-body">
        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <!-- Student ID / LRN -->
            <div class="recovery-form-group">
                <label for="student_id" class="recovery-label">Student ID / LRN Number</label>
                <div class="recovery-input-wrap">
                    <i class="fa-regular fa-id-badge recovery-input-icon"></i>
                    <input type="text" 
                           name="student_id" 
                           id="student_id" 
                           class="recovery-control @error('student_id') is-invalid @enderror" 
                           placeholder="e.g. 2026-00123 or LRN" 
                           value="{{ old('student_id') }}" 
                           required 
                           autofocus>
                </div>
                @error('student_id')
                    <div class="invalid-feedback" style="display: block; font-size: 0.825rem; color: var(--danger); margin-top: 0.35rem;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Registered Email -->
            <div class="recovery-form-group">
                <label for="email" class="recovery-label">Registered Email Address</label>
                <div class="recovery-input-wrap">
                    <i class="fa-regular fa-envelope recovery-input-icon"></i>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           class="recovery-control @error('email') is-invalid @enderror" 
                           placeholder="e.g. student@university.edu" 
                           value="{{ old('email') }}" 
                           required>
                </div>
                @error('email')
                    <div class="invalid-feedback" style="display: block; font-size: 0.825rem; color: var(--danger); margin-top: 0.35rem;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- New Password -->
            <div class="recovery-form-group">
                <label for="password" class="recovery-label">New Password</label>
                <div class="recovery-input-wrap">
                    <i class="fa-solid fa-lock recovery-input-icon"></i>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="recovery-control @error('password') is-invalid @enderror" 
                           placeholder="Create new password (min. 4 characters)" 
                           required>
                </div>
                @error('password')
                    <div class="invalid-feedback" style="display: block; font-size: 0.825rem; color: var(--danger); margin-top: 0.35rem;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Confirm New Password -->
            <div class="recovery-form-group">
                <label for="password_confirmation" class="recovery-label">Confirm New Password</label>
                <div class="recovery-input-wrap">
                    <i class="fa-solid fa-shield-halved recovery-input-icon"></i>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           class="recovery-control" 
                           placeholder="Re-enter your new password" 
                           required>
                </div>
            </div>

            <button type="submit" class="recovery-submit-btn">
                <i class="fa-solid fa-arrows-rotate"></i>
                <span>Update & Reset Password</span>
            </button>
        </form>

        <div class="recovery-footer-note">
            Remembered your password? 
            <a href="{{ route('login') }}">Back to Log In</a>
        </div>
    </div>
</div>
@endsection
