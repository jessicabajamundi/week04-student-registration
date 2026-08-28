@extends('layouts.app')

@section('title', 'Registered Students Directory')

@section('styles')
<style>
    .directory-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .directory-title-area h1 {
        font-size: 1.85rem;
        font-weight: 800;
        color: var(--gray-900);
        letter-spacing: -0.025em;
    }

    .directory-title-area p {
        color: var(--gray-500);
        font-size: 0.95rem;
        margin-top: 0.25rem;
    }

    .directory-card {
        background: #ffffff;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        overflow: hidden;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .custom-table thead {
        background: var(--gray-50);
        border-bottom: 1.5px solid var(--gray-200);
    }

    .custom-table th {
        padding: 1rem 1.25rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gray-500);
    }

    .custom-table td {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid var(--gray-100);
        font-size: 0.9rem;
        color: var(--gray-700);
        vertical-align: middle;
    }

    .custom-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .custom-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .student-cell {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .student-avatar-thumb {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary-light);
        background: var(--gray-100);
    }

    .student-info-name {
        font-weight: 700;
        color: var(--gray-900);
        text-decoration: none;
    }

    .student-info-name:hover {
        color: var(--primary);
    }

    .student-info-id {
        font-size: 0.775rem;
        color: var(--gray-500);
        font-family: monospace;
        font-weight: 600;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        border-radius: 20px;
        font-size: 0.775rem;
        font-weight: 600;
    }

    .badge-primary {
        background: var(--primary-light);
        color: var(--primary);
    }

    .badge-success {
        background: var(--success-light);
        color: #065f46;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--primary-light);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem auto;
    }

    .empty-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--gray-900);
        margin-bottom: 0.5rem;
    }

    .empty-desc {
        color: var(--gray-500);
        font-size: 0.95rem;
        max-width: 400px;
        margin: 0 auto 1.5rem auto;
    }

    .pagination-wrapper {
        padding: 1.25rem;
        display: flex;
        justify-content: center;
        border-top: 1px solid var(--gray-100);
    }
</style>
@endsection

@section('content')
<div class="directory-header">
    <div class="directory-title-area">
        <h1>Student Directory</h1>
        <p>Browse and review all registered students across departments.</p>
    </div>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i>
        <span>Register New Student</span>
    </a>
</div>

<div class="directory-card">
    @if ($students->count() > 0)
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Year Level</th>
                        <th>Contact</th>
                        <th>Registered Date</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>
                                <div class="student-cell">
                                    <img src="{{ asset('storage/' . $student->profile_picture) }}" 
                                         alt="{{ $student->full_name }}" 
                                         class="student-avatar-thumb"
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($student->full_name) }}&background=4f46e5&color=fff&size=44'">
                                    <div>
                                        <a href="{{ route('students.show', $student->id) }}" class="student-info-name">
                                            {{ $student->full_name }}
                                        </a>
                                        <div class="student-info-id">{{ $student->student_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-primary">{{ $student->program }}</span>
                            </td>
                            <td>
                                <span class="badge badge-success">{{ $student->year_level }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $student->email }}</div>
                                <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $student->mobile_number }}</div>
                            </td>
                            <td>
                                {{ $student->created_at->format('M d, Y') }}
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary btn-sm">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>View</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="pagination-wrapper">
                {{ $students->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <h2 class="empty-title">No Students Registered Yet</h2>
            <p class="empty-desc">Get started by enrolling a new student into the university portal using the registration form.</p>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-user-plus"></i>
                <span>Register First Student</span>
            </a>
        </div>
    @endif
</div>
@endsection
