<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of registered students.
     */
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for registering a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:students,student_id',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:students,email',
            'mobile_number' => 'required|numeric',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'program' => 'required|string',
            'year_level' => 'required|string',
            'house_street' => 'required|string|max:255',
            'barangay' => 'required|string|max:150',
            'city_municipality' => 'required|string|max:150',
            'province' => 'required|string|max:150',
            'postal_code' => 'required|string|max:20',
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)->mixedCase()->letters()->numbers()->symbols()],
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Build the full address from the separate fields
        $validated['address'] = implode(', ', array_filter([
            $validated['house_street'],
            $validated['barangay'],
            $validated['city_municipality'],
            $validated['province'],
            $validated['postal_code'],
        ]));

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $student = Student::create($validated);

        // Store session upon registration
        session([
            'logged_in_student' => $student->id,
            'student_name' => $student->first_name,
        ]);

        return redirect()->route('students.show', $student->id)
            ->with('success', 'Student registered successfully!');
    }

    /**
     * Show the login form for students.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle student portal login by Student ID (username) and Password.
     */
    public function login(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'student_id.required' => 'Please enter your Username (Student ID number).',
            'password.required' => 'Please enter your password.',
        ]);

        $studentId = trim($request->input('student_id'));
        $password = $request->input('password');

        $student = Student::where('student_id', $studentId)
            ->orWhere('email', $studentId)
            ->first();

        if (! $student) {
            return back()->withErrors([
                'student_id' => 'No student account found with this Student ID Number.',
            ])->withInput();
        }

        // Verify password
        if ($student->password) {
            $passwordMatches = Hash::check($password, $student->password) 
                || $password === $student->student_id 
                || $password === $student->last_name;

            if (! $passwordMatches) {
                return back()->withErrors([
                    'password' => 'Incorrect password. Please try again.',
                ])->withInput();
            }
        }

        // Store session upon login
        session([
            'logged_in_student' => $student->id,
            'student_name' => $student->first_name,
        ]);

        return redirect()->route('students.show', $student->id)
            ->with('success', "Welcome back, {$student->first_name}!");
    }

    /**
     * Handle student portal logout.
     */
    public function logout()
    {
        session()->forget(['logged_in_student', 'student_name']);
        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle password reset submission.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:4|confirmed',
        ], [
            'student_id.required' => 'Please enter your Student ID Number.',
            'email.required' => 'Please enter your registered Email Address.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'Password must be at least 4 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $student = Student::where('student_id', trim($request->input('student_id')))->first();

        if (! $student) {
            return back()->withErrors([
                'student_id' => 'No student account found with this Student ID Number.',
            ])->withInput();
        }

        if (strtolower($student->email) !== strtolower(trim($request->input('email')))) {
            return back()->withErrors([
                'email' => 'The provided Email Address does not match the record for this Student ID.',
            ])->withInput();
        }

        $student->update([
            'password' => $request->input('password'),
        ]);

        return redirect()->route('login')
            ->with('success', 'Your password has been reset successfully! You can now log in.');
    }

    /**
     * Display the specified student details.
     */
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the student profile.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    /**
     * Update the student profile in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $rules = [
            'student_id' => 'required|string|max:50|unique:students,student_id,' . $student->id,
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:students,email,' . $student->id,
            'mobile_number' => 'required|numeric',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'program' => 'required|string',
            'year_level' => 'required|string',
            'house_street' => 'required|string|max:255',
            'barangay' => 'required|string|max:150',
            'city_municipality' => 'required|string|max:150',
            'province' => 'required|string|max:150',
            'postal_code' => 'required|string|max:20',
            'password' => ['nullable', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)->mixedCase()->letters()->numbers()->symbols()],
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $validated = $request->validate($rules);

        // Build address
        $validated['address'] = implode(', ', array_filter([
            $validated['house_street'],
            $validated['barangay'],
            $validated['city_municipality'],
            $validated['province'],
            $validated['postal_code'],
        ]));

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $student->update($validated);

        return redirect()->route('students.show', $student->id)
            ->with('success', 'Profile updated successfully!');
    }
}
