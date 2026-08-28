<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a valid fake image file without requiring PHP GD extension.
     */
    private function createFakeImage(string $filename = 'avatar.png'): UploadedFile
    {
        // 1x1 pixel transparent PNG in base64
        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        return UploadedFile::fake()->createWithContent($filename, base64_decode($pngBase64));
    }

    public function test_registration_form_can_be_rendered(): void
    {
        $response = $this->get('/students/create');

        $response->assertStatus(200);
        $response->assertSee('Student Registration');
        $response->assertSee('Student ID');
        $response->assertSee('Personal Information');
    }

    public function test_student_can_be_registered_with_valid_data(): void
    {
        $response = $this->post('/students', [
            'student_id' => '2026-0001',
            'first_name' => 'Jane',
            'middle_name' => 'Marie',
            'last_name' => 'Doe',
            'email' => 'jane.doe@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2004-05-15',
            'gender' => 'Female',
            'program' => 'BS in Computer Science',
            'year_level' => '1st Year',
            'address' => '123 University Ave, Silicon City',
        ]);

        $student = Student::first();

        $this->assertNotNull($student);
        $this->assertEquals('2026-0001', $student->student_id);
        $this->assertEquals('Jane', $student->first_name);
        $this->assertEquals('Marie', $student->middle_name);
        $this->assertEquals('Doe', $student->last_name);
        $this->assertEquals('jane.doe@university.edu', $student->email);
        $this->assertEquals('09123456789', $student->mobile_number);
        $this->assertEquals('2004-05-15', $student->date_of_birth->format('Y-m-d'));
        $this->assertEquals('Female', $student->gender);
        $this->assertEquals('BS in Computer Science', $student->program);
        $this->assertEquals('1st Year', $student->year_level);
        $this->assertEquals('123 University Ave, Silicon City', $student->address);

        // Verify redirect with flash message
        $response->assertRedirect(route('students.show', $student->id));
        $response->assertSessionHas('success', 'Student registered successfully!');
    }

    public function test_registration_fails_when_required_fields_are_missing(): void
    {
        $response = $this->post('/students', []);

        $response->assertSessionHasErrors([
            'student_id',
            'first_name',
            'last_name',
            'email',
            'mobile_number',
            'date_of_birth',
            'gender',
            'program',
            'year_level',
            'address',
        ]);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_student_id_and_email_must_be_unique(): void
    {
        Storage::fake('public');

        Student::create([
            'student_id' => '2026-0001',
            'first_name' => 'Existing',
            'last_name' => 'User',
            'email' => 'existing@university.edu',
            'mobile_number' => '09999999999',
            'date_of_birth' => '2003-01-01',
            'gender' => 'Male',
            'program' => 'BS in Information Technology',
            'year_level' => '2nd Year',
            'address' => 'Sample Address',
            'profile_picture' => 'profile_pictures/test.jpg',
        ]);

        $photo = $this->createFakeImage('avatar2.png');

        $response = $this->post('/students', [
            'student_id' => '2026-0001',
            'first_name' => 'New',
            'last_name' => 'Student',
            'email' => 'existing@university.edu',
            'mobile_number' => '09111111111',
            'date_of_birth' => '2004-02-02',
            'gender' => 'Male',
            'program' => 'BS in Computer Science',
            'year_level' => '1st Year',
            'address' => 'Another Address',
            'profile_picture' => $photo,
        ]);

        $response->assertSessionHasErrors(['student_id', 'email']);
        $this->assertDatabaseCount('students', 1);
    }

    public function test_profile_picture_must_be_valid_image(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 500);

        $response = $this->post('/students', [
            'student_id' => '2026-0002',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2004-01-01',
            'gender' => 'Male',
            'program' => 'BS in Computer Science',
            'year_level' => '1st Year',
            'address' => 'Test Address',
            'profile_picture' => $file,
        ]);

        $response->assertSessionHasErrors(['profile_picture']);
    }

    public function test_student_details_page_can_be_viewed(): void
    {
        $student = Student::create([
            'student_id' => '2026-0003',
            'first_name' => 'Alex',
            'middle_name' => 'J.',
            'last_name' => 'Smith',
            'email' => 'alex.smith@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2003-08-20',
            'gender' => 'Non-Binary',
            'program' => 'BS in Data Science',
            'year_level' => '3rd Year',
            'address' => '456 Tech Park, Metro City',
            'profile_picture' => 'profile_pictures/alex.jpg',
        ]);

        $response = $this->get("/students/{$student->id}");

        $response->assertStatus(200);
        $response->assertSee('Alex J. Smith');
        $response->assertSee('2026-0003');
        $response->assertSee('BS in Data Science');
        $response->assertSee('alex.smith@university.edu');
    }

    public function test_students_index_page_can_be_viewed(): void
    {
        Student::create([
            'student_id' => '2026-0004',
            'first_name' => 'Sarah',
            'last_name' => 'Connor',
            'email' => 'sarah@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2002-11-10',
            'gender' => 'Female',
            'program' => 'BS in Computer Engineering',
            'year_level' => '4th Year',
            'address' => '789 Cyber Blvd',
            'profile_picture' => 'profile_pictures/sarah.jpg',
        ]);

        $response = $this->get('/students');

        $response->assertStatus(200);
        $response->assertSee('Sarah Connor');
        $response->assertSee('2026-0004');
        $response->assertSee('BS in Computer Engineering');
    }

    public function test_login_form_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Student Portal Login');
        $response->assertSee('Username (Student ID)');
        $response->assertSee('Password');
    }

    public function test_student_can_login_with_valid_student_id_and_password(): void
    {
        $student = Student::create([
            'student_id' => '2026-0099',
            'first_name' => 'Michael',
            'last_name' => 'Brown',
            'email' => 'michael.b@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2003-04-12',
            'gender' => 'Male',
            'program' => 'BS in Computer Science',
            'year_level' => '2nd Year',
            'address' => '100 University Rd',
            'password' => 'secret123',
            'profile_picture' => 'profile_pictures/michael.png',
        ]);

        $response = $this->post('/login', [
            'student_id' => '2026-0099',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('students.show', $student->id));
        $response->assertSessionHas('success', 'Welcome back, Michael!');
    }

    public function test_student_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'student_id' => 'non-existent-id',
            'password' => 'wrong-pass',
        ]);

        $response->assertSessionHasErrors(['student_id']);
    }

    public function test_student_login_fails_with_incorrect_password(): void
    {
        Student::create([
            'student_id' => '2026-0100',
            'first_name' => 'Anna',
            'last_name' => 'Taylor',
            'email' => 'anna@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2003-05-12',
            'gender' => 'Female',
            'program' => 'BS in Computer Science',
            'year_level' => '1st Year',
            'address' => '101 University Rd',
            'password' => 'myPassword123',
            'profile_picture' => 'profile_pictures/anna.png',
        ]);

        $response = $this->post('/login', [
            'student_id' => '2026-0100',
            'password' => 'wrongPassword',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    public function test_forgot_password_form_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Reset Password');
        $response->assertSee('Student ID Number');
        $response->assertSee('Registered Email Address');
    }

    public function test_student_can_reset_password_with_valid_student_id_and_email(): void
    {
        $student = Student::create([
            'student_id' => '2026-0200',
            'first_name' => 'Carlos',
            'last_name' => 'Gomez',
            'email' => 'carlos@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2004-03-10',
            'gender' => 'Male',
            'program' => 'BS in Information Systems',
            'year_level' => '2nd Year',
            'address' => 'Sample Address',
            'password' => 'oldPassword',
            'profile_picture' => 'profile_pictures/carlos.png',
        ]);

        $response = $this->post('/forgot-password', [
            'student_id' => '2026-0200',
            'email' => 'carlos@university.edu',
            'password' => 'newSecretPass123',
            'password_confirmation' => 'newSecretPass123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Your password has been reset successfully! You can now log in.');

        // Verify student can now log in with the new password
        $loginResponse = $this->post('/login', [
            'student_id' => '2026-0200',
            'password' => 'newSecretPass123',
        ]);

        $loginResponse->assertRedirect(route('students.show', $student->id));
    }

    public function test_password_reset_fails_with_mismatched_email(): void
    {
        Student::create([
            'student_id' => '2026-0201',
            'first_name' => 'David',
            'last_name' => 'Miller',
            'email' => 'david@university.edu',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2004-03-10',
            'gender' => 'Male',
            'program' => 'BS in Computer Science',
            'year_level' => '1st Year',
            'address' => 'Sample Address',
            'password' => 'oldPassword',
            'profile_picture' => 'profile_pictures/david.png',
        ]);

        $response = $this->post('/forgot-password', [
            'student_id' => '2026-0201',
            'email' => 'wrong-email@university.edu',
            'password' => 'newPass123',
            'password_confirmation' => 'newPass123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }
}
