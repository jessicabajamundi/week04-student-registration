@extends('layouts.app')

@section('title', 'Edit Profile: ' . $student->full_name)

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

    .form-control:focus {
        background-color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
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
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary);
        box-shadow: var(--shadow-sm);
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
        <h1>Edit Student Profile</h1>
        <p>Update your personal information, address, and profile credentials.</p>
    </div>

    <div class="card-body">
        <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data" id="editForm" novalidate>
            @csrf
            @method('PUT')

            <!-- SECTION 1: PERSONAL INFORMATION -->
            <div class="form-section-title">
                <i class="fa-solid fa-user"></i>
                <span>Personal Information</span>
            </div>

            <div class="form-grid-3">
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
                               value="{{ old('first_name', $student->first_name) }}" 
                               required>
                    </div>
                    @error('first_name')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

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
                               value="{{ old('middle_name', $student->middle_name) }}">
                    </div>
                    @error('middle_name')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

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
                               value="{{ old('last_name', $student->last_name) }}" 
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

            <div class="form-grid" style="margin-top: 1.25rem;">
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
                               value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" 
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

                <div class="form-group">
                    <label for="gender" class="form-label">
                        Gender <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-venus-mars input-icon"></i>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" required>
                            <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Non-Binary" {{ old('gender', $student->gender) == 'Non-Binary' ? 'selected' : '' }}>Non-Binary</option>
                            <option value="Prefer not to say" {{ old('gender', $student->gender) == 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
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

            <!-- SECTION 2: ACADEMIC IDENTIFICATION -->
            <div class="form-section-title">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Academic & Identity Information</span>
            </div>

            <div class="form-grid">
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
                               value="{{ old('student_id', $student->student_id) }}" 
                               required>
                    </div>
                    @error('student_id')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="program" class="form-label">
                        Degree Program <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-book-open-reader input-icon"></i>
                        <select name="program" id="program" class="form-control @error('program') is-invalid @enderror" required>
                            @php
                                $programs = [
                                    'BS in Computer Science',
                                    'BS in Information Technology',
                                    'BS in Information Systems',
                                    'BS in Computer Engineering',
                                    'BS in Software Engineering',
                                    'BS in Data Science',
                                    'BS in Business Administration',
                                    'BS in Accountancy'
                                ];
                            @endphp
                            @foreach($programs as $prog)
                                <option value="{{ $prog }}" {{ old('program', $student->program) == $prog ? 'selected' : '' }}>{{ $prog }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('program')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="year_level" class="form-label">
                        Year Level <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-layer-group input-icon"></i>
                        <select name="year_level" id="year_level" class="form-control @error('year_level') is-invalid @enderror" required>
                            @php
                                $years = ['1st Year' => '1st Year (Freshman)', '2nd Year' => '2nd Year (Sophomore)', '3rd Year' => '3rd Year (Junior)', '4th Year' => '4th Year (Senior)'];
                            @endphp
                            @foreach($years as $val => $label)
                                <option value="{{ $val }}" {{ old('year_level', $student->year_level) == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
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

            <!-- SECTION 3: CONTACT & LOCATION -->
            <div class="form-section-title">
                <i class="fa-solid fa-address-book"></i>
                <span>Contact Details & Address</span>
            </div>

            <div class="form-grid">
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
                               value="{{ old('email', $student->email) }}" 
                               required>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="mobile_number" class="form-label">
                        Mobile Number <span class="required-badge">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone input-icon"></i>
                        <input type="text" 
                               name="mobile_number" 
                               id="mobile_number" 
                               class="form-control @error('mobile_number') is-invalid @enderror" 
                               value="{{ old('mobile_number', $student->mobile_number) }}" 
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

                <div class="form-group col-span-full">
                    <label for="house_street" class="form-label">House/Unit No. & Street</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-house-chimney input-icon"></i>
                        <input type="text" 
                               name="house_street" 
                               id="house_street" 
                               class="form-control @error('house_street') is-invalid @enderror" 
                               value="{{ old('house_street', $student->house_street) }}" 
                               required>
                    </div>
                    @error('house_street')
                        <div class="invalid-feedback">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="region" class="form-label">Region</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-earth-asia input-icon"></i>
                        <input type="text" 
                               name="region" 
                               id="region" 
                               class="form-control @error('region') is-invalid @enderror" 
                               value="{{ old('region', $student->region) }}" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="province" class="form-label">Province</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-map input-icon"></i>
                        <input type="text" 
                               name="province" 
                               id="province" 
                               class="form-control @error('province') is-invalid @enderror" 
                               value="{{ old('province', $student->province) }}" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="city_municipality" class="form-label">City / Municipality</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-city input-icon"></i>
                        <input type="text" 
                               name="city_municipality" 
                               id="city_municipality" 
                               class="form-control @error('city_municipality') is-invalid @enderror" 
                               value="{{ old('city_municipality', $student->city_municipality) }}" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="barangay" class="form-label">Barangay</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-signs-post input-icon"></i>
                        <input type="text" 
                               name="barangay" 
                               id="barangay" 
                               class="form-control @error('barangay') is-invalid @enderror" 
                               value="{{ old('barangay', $student->barangay) }}" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="postal_code" class="form-label">Postal Code</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="text" 
                               name="postal_code" 
                               id="postal_code" 
                               class="form-control @error('postal_code') is-invalid @enderror" 
                               value="{{ old('postal_code', $student->postal_code) }}" 
                               required>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: PROFILE PICTURE -->
            <div class="form-section-title">
                <i class="fa-solid fa-camera"></i>
                <span>Profile Picture</span>
            </div>

            <div class="form-group">
                <label for="profile_picture" class="form-label">
                    Update Student Photo <span class="optional-badge">(Optional - Leave blank to keep current photo)</span>
                </label>
                <div class="upload-zone @error('profile_picture') is-invalid @enderror" id="uploadZone">
                    <input type="file"
                           name="profile_picture"
                           id="profile_picture"
                           class="upload-input"
                           accept="image/jpg,image/jpeg,image/png">
                    <div class="upload-preview-container" id="uploadPreviewContainer">
                        <img src="{{ $student->profile_picture ? asset('storage/' . $student->profile_picture) : '' }}" 
                             alt="Current Photo" 
                             class="preview-image" 
                             id="previewImage"
                             style="{{ $student->profile_picture ? 'display:block;' : 'display:none;' }}">
                        <div class="upload-icon-wrapper" id="uploadIconWrapper" style="{{ $student->profile_picture ? 'display:none;' : 'display:flex;' }}">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <div class="upload-text-main" id="uploadTextMain">{{ $student->profile_picture ? 'Change Photo (Click to upload new)' : 'Click or drag and drop your photo here' }}</div>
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

            <!-- SECTION 5: CHANGE PASSWORD -->
            <div class="form-section-title">
                <i class="fa-solid fa-lock"></i>
                <span>Change Password (Optional)</span>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="password" class="form-label">
                        <span>New Password</span>
                        <span class="optional-badge">(Leave blank to keep existing password)</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Enter new password">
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

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" 
                               name="password_confirmation" 
                               id="password_confirmation" 
                               class="form-control" 
                               placeholder="Re-type new password">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// ── Password mix-character warning ──────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const passwordWarning = document.getElementById('password-warning');

    if (passwordInput && passwordWarning) {
        passwordInput.addEventListener('input', function () {
            const val = passwordInput.value;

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

    // Profile Picture Preview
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
            if (iconWrapper) iconWrapper.style.display = 'none';
            textMain.textContent = file.name;
            textSub.textContent = (file.size / 1024).toFixed(1) + ' KB';
        };
        reader.readAsDataURL(file);
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            showPreview(this.files[0]);
        });
    }

    if (uploadZone) {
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
    }
});
</script>
@endsection
