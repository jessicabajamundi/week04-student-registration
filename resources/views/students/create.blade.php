@extends('layouts.app')

@section('title', 'Student Registration')

@section('styles')
<style>
    .registration-card {
        background: #ffffff;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        max-width: 900px;
        margin: 0 auto;
    }

    .card-header-banner {
        background: linear-gradient(135deg, #3730a3 0%, #4f46e5 50%, #0ea5e9 100%);
        padding: 2.5rem 2rem;
        color: white;
        text-align: center;
        position: relative;
    }

    .card-header-banner h1 {
        font-size: 1.875rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        margin-bottom: 0.5rem;
    }

    .card-header-banner p {
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.85);
        max-width: 600px;
        margin: 0 auto;
    }

    .card-body {
        padding: 2.5rem;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 1.75rem 0 1.25rem 0;
        padding-bottom: 0.6rem;
        border-bottom: 2px solid var(--gray-100);
    }

    .form-section-title:first-child {
        margin-top: 0;
    }

    .form-section-title i {
        color: var(--primary);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    .col-span-full {
        grid-column: 1 / -1;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-700);
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .required-badge {
        color: var(--danger);
        font-weight: 700;
    }

    .optional-badge {
        color: var(--gray-400);
        font-size: 0.75rem;
        font-weight: 500;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        color: var(--gray-400);
        font-size: 0.95rem;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        font-size: 0.925rem;
        font-family: inherit;
        color: var(--gray-900);
        background-color: var(--gray-50);
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        outline: none;
        transition: all 0.2s ease;
    }

    .form-control.no-icon {
        padding-left: 1rem;
    }

    .form-control:focus {
        background-color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
    }

    .form-control:focus + .input-icon,
    .form-control:focus ~ .input-icon {
        color: var(--primary);
    }

    .form-control.is-invalid {
        border-color: var(--danger);
        background-color: #fffafa;
    }

    .invalid-feedback {
        font-size: 0.8rem;
        color: var(--danger);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-top: 0.25rem;
    }

    textarea.form-control {
        min-height: 90px;
        resize: vertical;
        padding-top: 0.75rem;
    }

    /* File Upload Box */
    .upload-zone {
        border: 2px dashed var(--gray-300);
        border-radius: var(--radius-lg);
        padding: 1rem 1.5rem;
        text-align: center;
        background: var(--gray-50);
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
    }

    .upload-zone:hover,
    .upload-zone.dragover {
        border-color: var(--primary);
        background: var(--primary-light);
    }

    .upload-zone.is-invalid {
        border-color: var(--danger);
        background: var(--danger-light);
    }

    .upload-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .upload-preview-container {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .preview-image {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary);
        box-shadow: var(--shadow-md);
        display: none;
    }

    .upload-icon-wrapper {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1.1rem;
        box-shadow: var(--shadow-sm);
        flex-shrink: 0;
    }

    .upload-text-main {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--gray-700);
    }

    .upload-text-sub {
        font-size: 0.75rem;
        color: var(--gray-500);
    }

    .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2.25rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--gray-200);
    }

    @media (max-width: 768px) {
        .form-grid,
        .form-grid-3 {
            grid-template-columns: 1fr;
        }
        .card-body {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="registration-card">
    <div class="card-header-banner">
        <h1>Student Registration</h1>
        <p>Complete the official enrollment profile form. Please verify that all information and required attachments are accurate.</p>
    </div>

    <div class="card-body">
        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" id="registrationForm" novalidate>
            @csrf

            <!-- SECTION 1: PERSONAL INFORMATION -->
            <div class="form-section-title">
                <i class="fa-solid fa-user"></i>
                <span>Personal Information</span>
            </div>

            <!-- Full Name Grid -->
            <div class="form-grid-3">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name" class="form-label">
                        First Name <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user-tag input-icon"></i>
                        <input type="text" 
                               name="first_name" 
                               id="first_name" 
                               class="form-control @error('first_name') is-invalid @enderror" 
                               placeholder="e.g. John" 
                               value="{{ old('first_name') }}" 
                               required>
                    </div>
                    @error('first_name')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Middle Name -->
                <div class="form-group">
                    <label for="middle_name" class="form-label">
                        Middle Name <span class="optional-badge">(Optional)</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user input-icon"></i>
                        <input type="text" 
                               name="middle_name" 
                               id="middle_name" 
                               class="form-control @error('middle_name') is-invalid @enderror" 
                               placeholder="e.g. Robert" 
                               value="{{ old('middle_name') }}">
                    </div>
                    @error('middle_name')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name" class="form-label">
                        Last Name <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user-tag input-icon"></i>
                        <input type="text" 
                               name="last_name" 
                               id="last_name" 
                               class="form-control @error('last_name') is-invalid @enderror" 
                               placeholder="e.g. Doe" 
                               value="{{ old('last_name') }}" 
                               required>
                    </div>
                    @error('last_name')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Demographics Grid -->
            <div class="form-grid" style="margin-top: 1.25rem;">
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="date_of_birth" class="form-label">
                        Date of Birth <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-calendar-days input-icon"></i>
                        <input type="date" 
                               name="date_of_birth" 
                               id="date_of_birth" 
                               class="form-control @error('date_of_birth') is-invalid @enderror" 
                               value="{{ old('date_of_birth') }}" 
                               max="{{ date('Y-m-d') }}"
                               required>
                    </div>
                    @error('date_of_birth')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="form-group">
                    <label for="gender" class="form-label">
                        Gender <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-venus-mars input-icon"></i>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" required>
                            <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Non-Binary" {{ old('gender') == 'Non-Binary' ? 'selected' : '' }}>Non-Binary</option>
                            <option value="Prefer not to say" {{ old('gender') == 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                        </select>
                    </div>
                    @error('gender')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- SECTION 3: ACADEMIC IDENTIFICATION -->
            <div class="form-section-title">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Academic & Identity Information</span>
            </div>

            <div class="form-grid">
                <!-- Student ID / LRN -->
                <div class="form-group">
                    <label for="student_id" class="form-label">
                        Student ID / LRN <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-hashtag input-icon"></i>
                        <input type="text" 
                               name="student_id" 
                               id="student_id" 
                               class="form-control @error('student_id') is-invalid @enderror" 
                               placeholder="e.g. 2026-00123 or 12-digit LRN" 
                               value="{{ old('student_id') }}" 
                               required>
                    </div>
                    @error('student_id')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Program -->
                <div class="form-group">
                    <label for="program" class="form-label">
                        Degree Program <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-book-open-reader input-icon"></i>
                        <select name="program" id="program" class="form-control @error('program') is-invalid @enderror" required>
                            <option value="" disabled {{ old('program') ? '' : 'selected' }}>Select Academic Program</option>
                            <option value="BS in Computer Science" {{ old('program') == 'BS in Computer Science' ? 'selected' : '' }}>BS in Computer Science</option>
                            <option value="BS in Information Technology" {{ old('program') == 'BS in Information Technology' ? 'selected' : '' }}>BS in Information Technology</option>
                            <option value="BS in Information Systems" {{ old('program') == 'BS in Information Systems' ? 'selected' : '' }}>BS in Information Systems</option>
                            <option value="BS in Computer Engineering" {{ old('program') == 'BS in Computer Engineering' ? 'selected' : '' }}>BS in Computer Engineering</option>
                            <option value="BS in Software Engineering" {{ old('program') == 'BS in Software Engineering' ? 'selected' : '' }}>BS in Software Engineering</option>
                            <option value="BS in Data Science" {{ old('program') == 'BS in Data Science' ? 'selected' : '' }}>BS in Data Science</option>
                            <option value="BS in Business Administration" {{ old('program') == 'BS in Business Administration' ? 'selected' : '' }}>BS in Business Administration</option>
                            <option value="BS in Accountancy" {{ old('program') == 'BS in Accountancy' ? 'selected' : '' }}>BS in Accountancy</option>
                        </select>
                    </div>
                    @error('program')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Year Level -->
                <div class="form-group">
                    <label for="year_level" class="form-label">
                        Year Level <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-layer-group input-icon"></i>
                        <select name="year_level" id="year_level" class="form-control @error('year_level') is-invalid @enderror" required>
                            <option value="" disabled {{ old('year_level') ? '' : 'selected' }}>Select Year Level</option>
                            <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year (Freshman)</option>
                            <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year (Sophomore)</option>
                            <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year (Junior)</option>
                            <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year (Senior)</option>
                        </select>
                    </div>
                    @error('year_level')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- SECTION 4: CONTACT & LOCATION -->
            <div class="form-section-title">
                <i class="fa-solid fa-address-book"></i>
                <span>Contact Details & Address</span>
            </div>

            <div class="form-grid">
                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        Email Address <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               placeholder="e.g. student@auroracampus.edu" 
                               value="{{ old('email') }}" 
                               required>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Mobile Number -->
                <div class="form-group">
                    <label for="mobile_number" class="form-label">
                        Mobile Number <span class="required-badge">*</span>
                        <span class="optional-badge">(Numeric)</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone input-icon"></i>
                        <input type="text" 
                               name="mobile_number" 
                               id="mobile_number" 
                               class="form-control @error('mobile_number') is-invalid @enderror" 
                               placeholder="e.g. 09123456789" 
                               value="{{ old('mobile_number') }}" 
                               inputmode="numeric"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               required>
                    </div>
                    @error('mobile_number')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Address Sub-Fields -->
                <div class="form-group col-span-full">
                    <label class="form-label">
                        Residential Address <span class="required-badge">*</span>
                    </label>
                </div>
            </div>

            <!-- Address Fields Grid -->
            <div class="form-grid" style="margin-top: 0;">
                <!-- House/Unit No. & Street -->
                <div class="form-group col-span-full">
                    <label for="house_street" class="form-label">
                        House/Unit No. & Street
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-house-chimney input-icon"></i>
                        <input type="text" 
                               name="house_street" 
                               id="house_street" 
                               class="form-control @error('house_street') is-invalid @enderror" 
                               placeholder="e.g. 123 Rizal Street" 
                               value="{{ old('house_street') }}" 
                               required>
                    </div>
                    @error('house_street')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Region -->
                <div class="form-group">
                    <label for="region" class="form-label">
                        Region
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-earth-asia input-icon"></i>
                        <select name="region" 
                                id="region" 
                                class="form-control @error('region') is-invalid @enderror" 
                                required>
                            <option value="" disabled selected>Select Region</option>
                        </select>
                    </div>
                    @error('region')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Province -->
                <div class="form-group">
                    <label for="province" class="form-label">
                        Province
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-map input-icon"></i>
                        <select name="province" 
                                id="province" 
                                class="form-control @error('province') is-invalid @enderror" 
                                required disabled>
                            <option value="" disabled selected>Select Province</option>
                        </select>
                    </div>
                    @error('province')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- City / Municipality -->
                <div class="form-group">
                    <label for="city_municipality" class="form-label">
                        City / Municipality
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-city input-icon"></i>
                        <select name="city_municipality" 
                                id="city_municipality" 
                                class="form-control @error('city_municipality') is-invalid @enderror" 
                                required disabled>
                            <option value="" disabled selected>Select City / Municipality</option>
                        </select>
                    </div>
                    @error('city_municipality')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Barangay -->
                <div class="form-group">
                    <label for="barangay" class="form-label">
                        Barangay
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-signs-post input-icon"></i>
                        <select name="barangay" 
                                id="barangay" 
                                class="form-control @error('barangay') is-invalid @enderror" 
                                required disabled>
                            <option value="" disabled selected>Select Barangay</option>
                        </select>
                    </div>
                    @error('barangay')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Postal Code -->
                <div class="form-group">
                    <label for="postal_code" class="form-label">
                        Postal Code
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="text" 
                               name="postal_code" 
                               id="postal_code" 
                               class="form-control @error('postal_code') is-invalid @enderror" 
                               placeholder="e.g. 1100" 
                               value="{{ old('postal_code') }}" 
                               required>
                    </div>
                    @error('postal_code')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- SECTION 5: PROFILE PICTURE -->
            <div class="form-section-title">
                <i class="fa-solid fa-camera"></i>
                <span>Profile Picture</span>
            </div>

            <div class="form-group">
                <label for="profile_picture" class="form-label">
                    Student Photo <span class="required-badge">*</span>
                    <span class="optional-badge">(JPG, JPEG, PNG – Max 2MB)</span>
                </label>
                <div class="upload-zone @error('profile_picture') is-invalid @enderror" id="uploadZone">
                    <input type="file"
                           name="profile_picture"
                           id="profile_picture"
                           class="upload-input"
                           accept="image/jpg,image/jpeg,image/png"
                           required>
                    <div class="upload-preview-container" id="uploadPreviewContainer">
                        <img src="" alt="Preview" class="preview-image" id="previewImage">
                        <div class="upload-icon-wrapper" id="uploadIconWrapper">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <div class="upload-text-main" id="uploadTextMain">Click or drag and drop your photo here</div>
                        <div class="upload-text-sub" id="uploadTextSub">Supported formats: JPG, JPEG, PNG (Up to 2048 KB)</div>
                    </div>
                </div>
                @error('profile_picture')
                    <div class="invalid-feedback">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- SECTION 6: PORTAL ACCOUNT PASSWORD -->
            <div class="form-section-title">
                <i class="fa-solid fa-lock"></i>
                <span>Portal Account Password</span>
            </div>

            <div class="form-grid">
                <!-- Create Password -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <span>Create Password</span> <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Set account password"
                               required>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                    <div id="password-warning" style="font-size: 0.8rem; color: var(--warning); font-weight: 600; margin-top: 0.3rem; display: none; align-items: center; gap: 0.35rem;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>Warning: Must use a mix of characters (min 8, uppercase, lowercase, number, symbol)</span>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        Confirm Password
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" 
                               name="password_confirmation" 
                               id="password_confirmation" 
                               class="form-control" 
                               placeholder="Re-type your password"
                               required>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Register Student</span>
                </button>
            </div>

            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--gray-100); font-size: 0.9rem; color: var(--gray-600);">
                Already have a registered Student ID? 
                <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 700; text-decoration: none;">
                    Log In to Portal &rarr;
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const PSGC_API = 'https://psgc.gitlab.io/api';

    const regionSelect = document.getElementById('region');
    const provinceSelect = document.getElementById('province');
    const citySelect = document.getElementById('city_municipality');
    const barangaySelect = document.getElementById('barangay');

    // Store PSGC codes for cascade lookups
    let regionDataMap = {};
    let provinceDataMap = {};
    let cityDataMap = {};

    // Old values for re-selection after validation errors
    const oldRegion = @json(old('region', ''));
    const oldProvince = @json(old('province', ''));
    const oldCity = @json(old('city_municipality', ''));
    const oldBarangay = @json(old('barangay', ''));

    /**
     * Reset a <select> to its placeholder and disable it.
     */
    function resetSelect(selectEl, placeholder) {
        selectEl.innerHTML = `<option value="" disabled selected>${placeholder}</option>`;
        selectEl.disabled = true;
    }

    /**
     * Show a "Loading…" state on a <select>.
     */
    function setLoading(selectEl, label) {
        selectEl.innerHTML = `<option value="" disabled selected>Loading ${label}...</option>`;
        selectEl.disabled = true;
    }

    /**
     * Populate a <select> from an array of { name, code } items.
     */
    function populateSelect(selectEl, items, placeholder, preselect) {
        selectEl.innerHTML = `<option value="" disabled selected>${placeholder}</option>`;
        items.sort((a, b) => a.name.localeCompare(b.name));
        items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.name;
            opt.textContent = item.name;
            opt.dataset.code = item.code;
            if (preselect && item.name === preselect) {
                opt.selected = true;
            }
            selectEl.appendChild(opt);
        });
        selectEl.disabled = false;
    }

    /**
     * Get the PSGC code of the currently selected option.
     */
    function getSelectedCode(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        return opt ? opt.dataset.code : null;
    }

    // ── 1. Load Regions ─────────────────────────────────────────────
    fetch(`${PSGC_API}/regions/`)
        .then(r => r.json())
        .then(data => {
            const items = data.map(r => ({ name: r.name, code: r.code }));
            populateSelect(regionSelect, items, 'Select Region', oldRegion);

            // If there was an old region value, trigger the cascade
            if (oldRegion) {
                regionSelect.dispatchEvent(new Event('change'));
            }
        })
        .catch(() => {
            regionSelect.innerHTML = '<option value="" disabled selected>Failed to load regions</option>';
        });

    // ── 2. Region → Province ────────────────────────────────────────
    regionSelect.addEventListener('change', function () {
        const regionCode = getSelectedCode(regionSelect);
        if (!regionCode) return;

        // Reset downstream
        resetSelect(citySelect, 'Select City / Municipality');
        resetSelect(barangaySelect, 'Select Barangay');

        // NCR (code 130000000) has no provinces — skip straight to cities
        if (regionCode === '130000000') {
            provinceSelect.innerHTML = '<option value="NCR" selected>NCR — National Capital Region</option>';
            provinceSelect.disabled = false;
            // Auto-trigger city load
            loadCities(regionCode, null);
            return;
        }

        setLoading(provinceSelect, 'provinces');
        fetch(`${PSGC_API}/regions/${regionCode}/provinces/`)
            .then(r => r.json())
            .then(data => {
                const items = data.map(p => ({ name: p.name, code: p.code }));
                populateSelect(provinceSelect, items, 'Select Province', oldProvince);

                if (oldProvince) {
                    provinceSelect.dispatchEvent(new Event('change'));
                }
            })
            .catch(() => {
                provinceSelect.innerHTML = '<option value="" disabled selected>Failed to load</option>';
            });
    });

    // ── 3. Province → City / Municipality ───────────────────────────
    provinceSelect.addEventListener('change', function () {
        const regionCode = getSelectedCode(regionSelect);
        const provinceCode = getSelectedCode(provinceSelect);

        resetSelect(barangaySelect, 'Select Barangay');

        // For NCR, load cities from the region directly
        if (regionCode === '130000000') {
            loadCities(regionCode, null);
        } else {
            loadCities(null, provinceCode);
        }
    });

    function loadCities(regionCode, provinceCode) {
        setLoading(citySelect, 'cities');

        let url;
        if (regionCode) {
            url = `${PSGC_API}/regions/${regionCode}/cities-municipalities/`;
        } else {
            url = `${PSGC_API}/provinces/${provinceCode}/cities-municipalities/`;
        }

        fetch(url)
            .then(r => r.json())
            .then(data => {
                const items = data.map(c => ({ name: c.name, code: c.code }));
                populateSelect(citySelect, items, 'Select City / Municipality', oldCity);

                if (oldCity) {
                    citySelect.dispatchEvent(new Event('change'));
                }
            })
            .catch(() => {
                citySelect.innerHTML = '<option value="" disabled selected>Failed to load</option>';
            });
    }

    // ── 4. City / Municipality → Barangay ───────────────────────────
    citySelect.addEventListener('change', function () {
        const cityCode = getSelectedCode(citySelect);
        if (!cityCode) return;

        setLoading(barangaySelect, 'barangays');
        fetch(`${PSGC_API}/cities-municipalities/${cityCode}/barangays/`)
            .then(r => r.json())
            .then(data => {
                const items = data.map(b => ({ name: b.name, code: b.code }));
                populateSelect(barangaySelect, items, 'Select Barangay', oldBarangay);
            })
            .catch(() => {
                barangaySelect.innerHTML = '<option value="" disabled selected>Failed to load</option>';
            });
    });
});

// ── Password mix-character warning ──────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const passwordWarning = document.getElementById('password-warning');

    if (passwordInput && passwordWarning) {
        passwordInput.addEventListener('input', function () {
            const val = passwordInput.value;

            // Only check if user has started typing
            if (val.length === 0) {
                passwordWarning.style.display = 'none';
                return;
            }

            const hasUppercase = /[A-Z]/.test(val);
            const hasLowercase = /[a-z]/.test(val);
            const hasNumber = /[0-9]/.test(val);
            const hasSymbol = /[^A-Za-z0-9]/.test(val);
            const hasMinLength = val.length >= 8;

            const isValid = hasUppercase && hasLowercase && hasNumber && hasSymbol && hasMinLength;

            passwordWarning.style.display = isValid ? 'none' : 'flex';
        });
    }
});

// ── Profile Picture Preview ──────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const fileInput   = document.getElementById('profile_picture');
    const previewImg  = document.getElementById('previewImage');
    const uploadZone  = document.getElementById('uploadZone');
    const iconWrapper = document.getElementById('uploadIconWrapper');
    const textMain    = document.getElementById('uploadTextMain');
    const textSub     = document.getElementById('uploadTextSub');

    function showPreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
            iconWrapper.style.display = 'none';
            textMain.textContent = file.name;
            textSub.textContent = (file.size / 1024).toFixed(1) + ' KB';
        };
        reader.readAsDataURL(file);
    }

    fileInput.addEventListener('change', function () {
        showPreview(this.files[0]);
    });

    // Drag & drop support
    uploadZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });
    uploadZone.addEventListener('dragleave', function () {
        uploadZone.classList.remove('dragover');
    });
    uploadZone.addEventListener('drop', function (e) {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            fileInput.files = e.dataTransfer.files;
            showPreview(file);
        }
    });
});
</script>
@endsection

