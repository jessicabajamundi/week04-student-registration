@extends('layouts.app')

@section('title', 'Student Login')

@section('styles')
<style>
    .login-wrapper-card {
        background: #ffffff;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        max-width: 480px;
        margin: 1.5rem auto;
    }

    .login-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
        padding: 2.25rem 2rem;
        color: white;
        text-align: center;
    }

    .login-icon-avatar {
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

    .login-header h1 {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        margin-bottom: 0.35rem;
    }

    .login-header p {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.8);
    }

    .login-body {
        padding: 2.25rem;
    }

    .login-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .login-label {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--gray-700);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .login-label span.sub-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--gray-500);
    }

    .login-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .login-input-icon {
        position: absolute;
        left: 1rem;
        color: var(--gray-400);
        font-size: 1rem;
        pointer-events: none;
    }

    .login-control {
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

    .login-control:focus {
        background-color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
    }

    .login-control.is-invalid {
        border-color: var(--danger);
        background-color: #fffafa;
    }

    .toggle-password-btn {
        position: absolute;
        right: 0.75rem;
        background: transparent;
        border: none;
        color: var(--gray-400);
        cursor: pointer;
        padding: 0.5rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .toggle-password-btn:hover {
        color: var(--gray-700);
    }

    .login-submit-btn {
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
        margin-top: 0.5rem;
    }

    .login-submit-btn:hover {
        background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.4);
        transform: translateY(-1px);
    }

    .login-footer-note {
        text-align: center;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--gray-100);
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    .login-footer-note a {
        color: var(--primary);
        font-weight: 700;
        text-decoration: none;
    }

    .login-footer-note a:hover {
        text-decoration: underline;
    }
</style>
@endsection

@section('content')
<div class="login-wrapper-card">
    <div class="login-header">
        <div class="login-icon-avatar">
            <i class="fa-solid fa-user-lock"></i>
        </div>
        <h1>Student Portal Login</h1>
        <p>Enter your Student ID / LRN number and password to sign in.</p>
    </div>

    <div class="login-body">
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <!-- Username / Student ID / LRN Field -->
            <div class="login-form-group">
                <label for="student_id" class="login-label">
                    <span>Username (Student ID / LRN)</span>
                    <span class="sub-label">Student ID / LRN</span>
                </label>
                <div class="login-input-wrap">
                    <i class="fa-regular fa-id-badge login-input-icon"></i>
                    <input type="text" 
                           name="student_id" 
                           id="student_id" 
                           class="login-control @error('student_id') is-invalid @enderror" 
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

            <!-- Password Field -->
            <div class="login-form-group">
                <label for="password" class="login-label">
                    <span>Password</span>
                </label>
                <div class="login-input-wrap">
                    <i class="fa-solid fa-lock login-input-icon"></i>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="login-control @error('password') is-invalid @enderror" 
                           placeholder="Enter your password" 
                           required>
                    <button type="button" class="toggle-password-btn" id="togglePasswordBtn" title="Toggle password visibility">
                        <i class="fa-regular fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback" style="display: block; font-size: 0.825rem; color: var(--danger); margin-top: 0.35rem;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <div style="display: flex; justify-content: flex-end; margin-top: 0.5rem;">
                    <a href="{{ route('password.request') }}" style="color: var(--primary); font-size: 0.825rem; font-weight: 600; text-decoration: none;">
                        Forgot Password?
                    </a>
                </div>
            </div>

            <button type="submit" class="login-submit-btn">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Sign In to Portal</span>
            </button>
        </form>

        <div class="login-footer-note">
            Don't have an account yet? 
            <a href="{{ route('students.create') }}">Sign Up / Register here</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            });
        }
    });
</script>
@endsection
