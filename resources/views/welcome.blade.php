@extends('layouts.app')

@section('title', 'Welcome to the AuroraCampus Portal')

@section('styles')
<style>
    .welcome-hero {
        text-align: center;
        max-width: 850px;
        margin: 1.5rem auto 3rem auto;
        padding: 0 1rem;
    }

    .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 0.45rem 1.1rem;
        border-radius: 30px;
        font-size: 0.875rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    .welcome-title {
        font-size: 2.75rem;
        font-weight: 800;
        color: var(--gray-900);
        line-height: 1.2;
        letter-spacing: -0.03em;
        margin-bottom: 1rem;
    }

    .welcome-title span {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .welcome-subtitle {
        font-size: 1.15rem;
        color: var(--gray-600);
        line-height: 1.6;
        max-width: 650px;
        margin: 0 auto;
    }

    /* Choice Options Container */
    .portal-options-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        max-width: 850px;
        margin: 0 auto 3.5rem auto;
    }

    .option-card {
        background: #ffffff;
        border-radius: var(--radius-xl);
        border: 1.5px solid var(--gray-200);
        padding: 2.5rem 2rem;
        text-align: center;
        box-shadow: var(--shadow-md);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .option-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: transparent;
        transition: all 0.3s ease;
    }

    .option-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-light);
    }

    .option-card.login-card:hover::before {
        background: linear-gradient(90deg, #0ea5e9, #38bdf8);
    }

    .option-card.signup-card:hover::before {
        background: linear-gradient(90deg, var(--primary), #6366f1);
    }

    .option-icon-box {
        width: 76px;
        height: 76px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease;
    }

    .option-card:hover .option-icon-box {
        transform: scale(1.08);
    }

    .login-card .option-icon-box {
        background: #e0f2fe;
        color: #0284c7;
    }

    .signup-card .option-icon-box {
        background: var(--primary-light);
        color: var(--primary);
    }

    .option-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--gray-900);
        margin-bottom: 0.6rem;
    }

    .option-desc {
        font-size: 0.925rem;
        color: var(--gray-500);
        line-height: 1.5;
        margin-bottom: 2rem;
        flex: 1;
    }

    .option-btn {
        width: 100%;
        padding: 0.875rem 1.5rem;
        font-size: 1rem;
        font-weight: 700;
        border-radius: var(--radius-md);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-login {
        background: #f0f9ff;
        color: #0369a1;
        border: 1.5px solid #bae6fd;
    }

    .btn-login:hover {
        background: #0284c7;
        color: white;
        border-color: #0284c7;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35);
    }

    .btn-signup {
        background: linear-gradient(135deg, var(--primary) 0%, #6366f1 100%);
        color: white;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
    }

    .btn-signup:hover {
        background: linear-gradient(135deg, var(--primary-hover) 0%, #4f46e5 100%);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
    }

    /* Features Row */
    .portal-features-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        max-width: 900px;
        margin: 0 auto;
    }

    .feature-item {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(8px);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        text-align: center;
    }

    .feature-icon {
        font-size: 1.4rem;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .feature-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--gray-900);
        margin-bottom: 0.25rem;
    }

    .feature-text {
        font-size: 0.825rem;
        color: var(--gray-500);
    }

    @media (max-width: 768px) {
        .welcome-title {
            font-size: 2rem;
        }

        .portal-options-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        .portal-features-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="welcome-hero">
    <div class="welcome-badge">
        <i class="fa-solid fa-graduation-cap"></i>
        <span>Official AuroraCampus Portal</span>
    </div>
    
    <h1 class="welcome-title">
        Welcome to the <span>AuroraCampus Portal</span>
    </h1>
    
    <p class="welcome-subtitle">
        Your unified gateway for student registration, academic profile management, and AuroraCampus record services. Please choose an option below to proceed.
    </p>
</div>

<!-- Choice Grid: Log-in vs Sign-up -->
<div class="portal-options-grid">
    <!-- Option 1: Log-in -->
    <div class="option-card login-card">
        <div class="option-icon-box">
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </div>
        <h2 class="option-title">Log In</h2>
        <p class="option-desc">
            Already a registered student? Sign in using your Student ID / LRN or Registered Email to access your student profile and records.
        </p>
        <a href="{{ route('login') }}" class="option-btn btn-login">
            <span>Log In to Portal</span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <!-- Option 2: Sign-up -->
    <div class="option-card signup-card">
        <div class="option-icon-box">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h2 class="option-title">Sign Up</h2>
        <p class="option-desc">
            New student applicant or enrollee? Complete your official registration form and upload your required profile credentials.
        </p>
        <a href="{{ route('students.create') }}" class="option-btn btn-signup">
            <span>Register as Student</span>
            <i class="fa-solid fa-user-pen"></i>
        </a>
    </div>
</div>

<!-- Quick Highlights -->
<div class="portal-features-row">
    <div class="feature-item">
        <div class="feature-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="feature-title">Verified Identity</div>
        <div class="feature-text">Secure student database with unique ID & photo validation.</div>
    </div>

    <div class="feature-item">
        <div class="feature-icon">
            <i class="fa-solid fa-bolt"></i>
        </div>
        <div class="feature-title">Instant Enrollment</div>
        <div class="feature-text">Fast, paperless registration with digital profile generation.</div>
    </div>

    <div class="feature-item">
        <div class="feature-icon">
            <i class="fa-solid fa-address-card"></i>
        </div>
        <div class="feature-title">Profile Management</div>
        <div class="feature-text">Secure online access to your official student profile and records.</div>
    </div>
</div>
@endsection
