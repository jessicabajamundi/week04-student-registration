@extends('layouts.app')

@section('title', 'Student Profile: ' . $student->full_name)

@section('styles')
<style>
    .profile-card {
        background: #ffffff;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        max-width: 1050px;
        margin: 0 auto;
    }

    .profile-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%);
        padding: 3rem 2.5rem 2rem 2.5rem;
        color: white;
        position: relative;
    }

    .profile-header-content {
        display: flex;
        align-items: center;
        gap: 2rem;
    }

    .profile-avatar-wrapper {
        position: relative;
        flex-shrink: 0;
    }

    .profile-avatar {
        width: 155px;
        height: 155px;
        border-radius: var(--radius-lg);
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        background-color: #f1f5f9;
    }

    .profile-info {
        flex: 1;
    }

    .profile-id-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(8px);
        padding: 0.35rem 0.85rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .profile-name {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 0.5rem;
    }

    .profile-meta-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.75rem;
        border-radius: 6px;
        font-size: 0.825rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.12);
    }

    .meta-badge.program-badge {
        background: #0ea5e9;
        color: white;
    }

    .meta-badge.year-badge {
        background: #10b981;
        color: white;
    }

    .profile-body {
        padding: 2.5rem;
    }

    .details-section-title {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 1.75rem 0 1.25rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 1.5px solid var(--gray-100);
    }

    .details-section-title:first-child {
        margin-top: 0;
    }

    .details-section-title i {
        color: var(--primary);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .detail-item {
        background: var(--gray-50);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-md);
        padding: 1.25rem 1.5rem;
        min-height: 80px;
        display: flex;
        align-items: center;
        gap: 1.15rem;
        transition: all 0.2s ease;
    }

    .detail-item:hover {
        border-color: var(--primary-light);
        background: #ffffff;
        box-shadow: var(--shadow-sm);
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-icon-box {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        background: var(--primary-light);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .detail-info {
        flex: 1;
    }

    .detail-label {
        font-size: 0.775rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--gray-500);
        margin-bottom: 0.2rem;
    }

    .detail-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--gray-900);
        word-break: break-word;
    }

    .detail-value a {
        color: var(--primary);
        text-decoration: none;
    }

    .detail-value a:hover {
        text-decoration: underline;
    }

    .profile-footer-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--gray-200);
    }

    @media (max-width: 768px) {
        .profile-header-content {
            flex-direction: column;
            text-align: center;
            gap: 1.25rem;
        }

        .profile-meta-badges {
            justify-content: center;
        }

        .details-grid {
            grid-template-columns: 1fr;
        }

        .profile-body {
            padding: 1.5rem;
        }

        .profile-footer-actions {
            flex-direction: column;
        }

        .profile-footer-actions .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="profile-card">
    <!-- Header Banner -->
    <div class="profile-header">
        <div class="profile-header-content">
            <div class="profile-avatar-wrapper">
                <img src="{{ $student->profile_picture ? asset('storage/' . $student->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($student->full_name) . '&background=4f46e5&color=fff&size=140' }}" 
                     alt="{{ $student->full_name }}" 
                     class="profile-avatar"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($student->full_name) }}&background=4f46e5&color=fff&size=140'">
            </div>

            <div class="profile-info">
                <div class="profile-id-badge">
                    <i class="fa-solid fa-id-badge"></i>
                    <span>{{ $student->student_id }}</span>
                </div>
                <h1 class="profile-name">{{ $student->full_name }}</h1>
                <div class="profile-meta-badges">
                    <span class="meta-badge program-badge">
                        <i class="fa-solid fa-graduation-cap"></i>
                        {{ $student->program }}
                    </span>
                    <span class="meta-badge year-badge">
                        <i class="fa-solid fa-layer-group"></i>
                        {{ $student->year_level }}
                    </span>
                    <span class="meta-badge">
                        <i class="fa-solid fa-venus-mars"></i>
                        {{ $student->gender }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Body Information -->
    <div class="profile-body">
        <!-- Personal & Demographic Details -->
        <div class="details-section-title">
            <i class="fa-solid fa-user-circle"></i>
            <span>Personal Information</span>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-regular fa-id-card"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">First Name</div>
                    <div class="detail-value">{{ $student->first_name }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-regular fa-id-card"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Middle Name</div>
                    <div class="detail-value">{{ $student->middle_name ?: 'N/A' }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-regular fa-id-card"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Last Name</div>
                    <div class="detail-value">{{ $student->last_name }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Date of Birth</div>
                    <div class="detail-value">
                        {{ $student->date_of_birth->format('F d, Y') }} 
                        <span style="color: var(--gray-500); font-weight: normal; font-size: 0.85rem;">
                            ({{ $student->date_of_birth->age }} years old)
                        </span>
                    </div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-venus-mars"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Gender</div>
                    <div class="detail-value">{{ $student->gender }}</div>
                </div>
            </div>
        </div>

        <!-- Academic & Enrollment Info -->
        <div class="details-section-title">
            <i class="fa-solid fa-school"></i>
            <span>Academic Enrollment</span>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-hashtag"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Student ID / LRN</div>
                    <div class="detail-value">{{ $student->student_id }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Degree Program</div>
                    <div class="detail-value">{{ $student->program }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Year Level</div>
                    <div class="detail-value">{{ $student->year_level }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Registration Date</div>
                    <div class="detail-value">{{ $student->created_at->format('F d, Y \a\t h:i A') }}</div>
                </div>
            </div>
        </div>

        <!-- Contact & Residence Details -->
        <div class="details-section-title">
            <i class="fa-solid fa-map-location-dot"></i>
            <span>Contact & Address</span>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Email Address</div>
                    <div class="detail-value">
                        <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                    </div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Mobile Number</div>
                    <div class="detail-value">
                        <a href="tel:{{ $student->mobile_number }}">{{ $student->mobile_number }}</a>
                    </div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">House/Unit No. & Street</div>
                    <div class="detail-value">{{ $student->house_street ?: 'N/A' }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-signs-post"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Barangay</div>
                    <div class="detail-value">{{ $student->barangay ?: 'N/A' }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-city"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">City / Municipality</div>
                    <div class="detail-value">{{ $student->city_municipality ?: 'N/A' }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-map"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Province</div>
                    <div class="detail-value">{{ $student->province ?: 'N/A' }}</div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-icon-box">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="detail-info">
                    <div class="detail-label">Postal Code</div>
                    <div class="detail-value">{{ $student->postal_code ?: 'N/A' }}</div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="profile-footer-actions" style="justify-content: flex-end;">
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Profile</span>
            </a>
        </div>
    </div>
</div>
@endsection
