## Project Title 

##  Introduction

# 1. Purpose of a Student Registration System
AuroraCampus is designed to make student registration faster, easier, and more organized. It allows students to enter and submit their personal and academic information while helping administrators manage student records efficiently.

# 2. Importance of Data Validation
Data validation ensures that the information entered in AuroraCampus is correct, complete, and follows the required format. For example, the phone number should contain numbers only, while required fields should not be left blank. This helps prevent errors and inaccurate records.

# 3. Role of Registration Systems in Enterprise Applications
Registration systems like AuroraCampus help organizations manage large amounts of student data efficiently. They provide a centralized system for storing, updating, and accessing records, making administrative processes more organized and reliable.

##  Objectives

- Develop a functional student registration system using Laravel.
- Apply data validation to ensure accurate and complete student information.
- Learn how to store and manage student records using a database.
- Understand the role of registration systems in enterprise applications.
- Improve skills in web development, database management, and system design.

## Laravel Request Lifecycle

### Steps in the Lifecycle:
1. **Browser / Client** – The student fills out and submits the registration form via HTTP Request.
2. **Entry Point & Kernel** – The request enters `public/index.php`, boots the framework, and passes through HTTP middleware.
3. **Route** – Laravel (`routes/web.php`) receives the request and resolves the matching route and controller method.
4. **Controller** – `StudentController@store` receives and handles the incoming HTTP request.
5. **Validation** – Laravel validates the input data against defined validation rules (required, unique, image types, etc.).
6. **Model** – The `Student` Eloquent Model interacts with the database to structure and save the student record.
7. **Database** – Validated data is permanently stored in the database (`students` table).
8. **Response** – Laravel creates an HTTP response (such as a redirect with flash success message or validation errors) and returns it to the student's browser.

### Request Lifecycle Flowchart

```mermaid
flowchart TD
    A["👤 1. Browser / Client<br>(Student submits form)"] -->|"HTTP POST /students"| B["⚡ 2. Entry Point<br>(public/index.php & HTTP Kernel)"]
    B --> C["🌐 3. Route Engine<br>(routes/web.php)"]
    C --> D["🛡️ 4. Middleware<br>(CSRF Token & Sessions)"]
    D --> E["⚙️ 5. StudentController<br>(store() method)"]
    E --> F{"🔍 6. Data Validation<br>(Rule Checking)"}
    
    F -- "❌ Invalid Data" --> G["↩️ Redirect Back<br>(with validation error messages)"]
    G --> A
    
    F -- "✅ Valid Data" --> H["📦 7. Student Model<br>(App\\Models\\Student)"]
    H --> I[("🗄️ 8. Database<br>(INSERT into students table)")]
    I --> J["✨ 9. Flash Message<br>(Session success status)"]
    J --> K["🚀 10. HTTP Response<br>(Redirect to student list)"]
    K --> A
```

### Request Lifecycle Sequence Diagram

```mermaid
sequenceDiagram
    autonumber
    actor Student as 👤 Student / Browser
    participant Router as 🌐 Route (web.php)
    participant Ctrl as ⚙️ StudentController
    participant Val as 🛡️ Validation Rules
    participant Model as 📦 Student Model
    participant DB as 🗄️ Database

    Student->>Router: POST /students (Form Data & Profile Picture)
    Router->>Ctrl: store(Request $request)
    Ctrl->>Val: Validate Form Inputs
    
    alt Validation Fails
        Val-->>Student: 302 Redirect Back (Errors & Old Input)
    else Validation Passes
        Val->>Ctrl: Validated Array
        Ctrl->>Model: Student::create($validatedData)
        Model->>DB: INSERT INTO students (...)
        DB-->>Model: New Student ID & Timestamps
        Model-->>Ctrl: Student Instance
        Ctrl-->>Student: 302 Redirect to /students (Success Flash Message)
    end
```


## Validation Rules 

**Required Fields** - Ensures important information, such as name and student ID, is not left blank.
**Unique Constraints** - Prevents duplicate information, such as using the same student ID or email for multiple accounts.
**Email Validation** - Ensures the email address follows a valid email format, such as johndoe@gmail.com.
**Numeric Validation** - Ensures fields that should contain numbers only, such as phone numbers or student IDs, do not accept letters or invalid characters.
**Image Validation** - Ensures uploaded profile pictures are valid image files and use accepted formats such as JPG or PNG.
**File Size Restrictions** - Prevents users from uploading files that are too large, which helps save storage space and maintain system performance.
## 6. Database Design

### 6.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    STUDENTS {
        bigint id PK "Auto Increment"
        string student_id UK "Unique Student Identification Number"
        string first_name "Max: 100 characters"
        string middle_name "Max: 100 characters (Nullable)"
        string last_name "Max: 100 characters"
        string email UK "Unique Student Email Address"
        string mobile_number "Student Mobile/Contact Number"
        date date_of_birth "Date of Birth (YYYY-MM-DD)"
        string gender "Student Gender"
        string program "Enrolled Degree / Program"
        string year_level "Academic Year Level"
        text address "Full / Combined Address"
        string region "Region (Nullable)"
        string house_street "House No. / Street (Nullable)"
        string barangay "Barangay (Nullable)"
        string city_municipality "City / Municipality (Nullable)"
        string province "Province (Nullable)"
        string postal_code "Postal / ZIP Code (Nullable)"
        string password "Hashed Password (Nullable)"
        string profile_picture "Image File Path (Nullable)"
        timestamp created_at "Record Creation Timestamp"
        timestamp updated_at "Record Last Update Timestamp"
    }

    USERS {
        bigint id PK "Auto Increment"
        string name "User / Admin Name"
        string email UK "Unique User Email"
        timestamp email_verified_at "Email Verification Date (Nullable)"
        string password "Hashed Account Password"
        string remember_token "Remember Token (Nullable)"
        timestamp created_at "Record Creation Timestamp"
        timestamp updated_at "Record Last Update Timestamp"
    }
```

![AuroraCampus ERD](documentation/auroracampus%20(ERD).png)

---

### 6.2 Table Structure

#### Table Name: `students`
This table stores all registered student records, including personal information, contact info, academic details, granular address components, credentials, and profile image file references.

| Column Name | Data Type | Length / Format | Nullable | Key / Constraint | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | 20 digits | No | **PRIMARY KEY**, Auto-Increment | Unique record identifier |
| `student_id` | `VARCHAR` | 255 | No | **UNIQUE** | Unique institutional student ID number |
| `first_name` | `VARCHAR` | 100 | No | - | Student's given name |
| `middle_name` | `VARCHAR` | 100 | Yes | - | Student's middle name (optional) |
| `last_name` | `VARCHAR` | 100 | No | - | Student's surname / last name |
| `email` | `VARCHAR` | 255 | No | **UNIQUE** | Student's unique email address |
| `mobile_number` | `VARCHAR` | 255 | No | - | Student's contact / phone number |
| `date_of_birth` | `DATE` | `YYYY-MM-DD` | No | - | Date of birth |
| `gender` | `VARCHAR` | 255 | No | - | Gender identity (e.g., Male, Female, Other) |
| `program` | `VARCHAR` | 255 | No | - | Academic program/course enrolled |
| `year_level` | `VARCHAR` | 255 | No | - | Current year level (e.g., 1st Year, 2nd Year) |
| `address` | `TEXT` | - | No | - | Complete address string |
| `region` | `VARCHAR` | 150 | Yes | - | Region name/code |
| `house_street` | `VARCHAR` | 255 | Yes | - | House number, building, and street name |
| `barangay` | `VARCHAR` | 150 | Yes | - | Barangay / Sub-district |
| `city_municipality` | `VARCHAR` | 150 | Yes | - | City or Municipality |
| `province` | `VARCHAR` | 150 | Yes | - | Province name |
| `postal_code` | `VARCHAR` | 20 | Yes | - | Postal / ZIP Code |
| `password` | `VARCHAR` | 255 | Yes | - | Hashed security password |
| `profile_picture` | `VARCHAR` | 255 | Yes | - | Stored file path of uploaded profile picture |
| `created_at` | `TIMESTAMP` | `YYYY-MM-DD HH:MM:SS` | Yes | - | Timestamp when the record was created |
| `updated_at` | `TIMESTAMP` | `YYYY-MM-DD HH:MM:SS` | Yes | - | Timestamp when the record was last modified |

---

#### Table Name: `users`
This table handles administrative and general user authentication for the system.

| Column Name | Data Type | Length / Format | Nullable | Key / Constraint | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | 20 digits | No | **PRIMARY KEY**, Auto-Increment | Unique user identifier |
| `name` | `VARCHAR` | 255 | No | - | User / Admin full name |
| `email` | `VARCHAR` | 255 | No | **UNIQUE** | User email address for authentication |
| `email_verified_at` | `TIMESTAMP` | `YYYY-MM-DD HH:MM:SS` | Yes | - | Timestamp when email was verified |
| `password` | `VARCHAR` | 255 | No | - | Hashed authentication password |
| `remember_token` | `VARCHAR` | 100 | Yes | - | Remember me session token |
| `created_at` | `TIMESTAMP` | `YYYY-MM-DD HH:MM:SS` | Yes | - | Timestamp of account creation |
| `updated_at` | `TIMESTAMP` | `YYYY-MM-DD HH:MM:SS` | Yes | - | Timestamp of last account update |

---

### 6.3 Data Types Used

- **`BIGINT UNSIGNED`**: Used for `id` fields to store large, positive numeric identifiers capable of scaling with large volumes of records.
- **`VARCHAR` (String)**: Used for text data with length limitations (names, email, phone numbers, codes, hashed passwords, file paths).
- **`TEXT`**: Used for unbounded or long narrative strings such as complete addresses.
- **`DATE`**: Used specifically for `date_of_birth` storing calendar dates in `YYYY-MM-DD` format.
- **`TIMESTAMP`**: Used for system audit tracking (`created_at`, `updated_at`, `email_verified_at`).

---

### 6.4 Primary Keys

- **`students.id`**: An auto-incrementing unsigned 64-bit integer (`BIGINT UNSIGNED`) serving as the unique surrogate primary key for every student record.
- **`users.id`**: The primary key uniquely identifying each administrative user account.

---

### 6.5 Database Constraints & Integrity Rules

1. **PRIMARY KEY Constraint**:
   - Enforced on `id` columns to guarantee that each record is uniquely identified and cannot be null.
2. **UNIQUE Constraint**:
   - `students.student_id`: Prevents duplicate student registrations with the same student ID.
   - `students.email`: Ensures each student account has a distinct email address.
   - `users.email`: Ensures administrative usernames/emails remain unique across accounts.
3. **NOT NULL Constraint**:
   - Enforced on essential fields (`student_id`, `first_name`, `last_name`, `email`, `mobile_number`, `date_of_birth`, `gender`, `program`, `year_level`, `address`) to avoid missing critical data.
4. **NULLABLE Fields**:
   - Optional fields such as `middle_name`, `region`, `house_street`, `barangay`, `city_municipality`, `province`, `postal_code`, `password`, and `profile_picture` allow `NULL` values when not provided.
5. **Data Hashing & Security Integrity**:
   - Sensitive fields such as `password` are securely stored as hashed strings (Bcrypt/Argon2) before database persistence.
## Flowchart ##
<img src="documentation/Flowchart.png" width="700">

## Screenshots ##
<img src="Screenshots/Registration Form 1.png" width="700">
<img src="Screenshots/Registration Form 2.png" width="700">
<img src="Screenshots/Validation Errors.png" width="700">
<img src="Screenshots/Flash Message.png" width="700">
<img src="Screenshots/Successful Registration.png" width="700">
<img src="Screenshots/Student Profile Page 1.png" width="700">
<img src="Screenshots/Student Profile Page 2.png" width="700">
<img src="Screenshots/Database Table.png" width="700">
<img src="Screenshots/VS Code Project Structure.png" width="700">
<img src="Screenshots/Uploaded Profile Picture.png" width="700">

## Problems Encountered ##
- Address fields were difficult to validate and manage
- Profile picture caused database errors when left empty
- Form inputs were lost after validation errors
- Duplicate Student ID and email caused registration errors
- Profile updates triggered duplicate ID/email errors
- Student login was unavailable due to missing password setup
- No success or error notifications after system actions

## Solutions ##
- Address Fields: We separated the address into individual fields like barangay, city, province, and ZIP code to make the information easier to organize and validate.
- Profile Picture: We made the profile picture optional and added a default avatar so students can register even without uploading an image.
- Lost Form Inputs: We used Laravel’s `old()` helper to keep the information already entered by the student whenever a validation error occurs.
- Duplicate Student ID and Email: We added unique validation rules to prevent students from registering with a Student ID or email that is already being used.
- Profile Update Errors: We adjusted the validation to ignore the student’s current record so they can update their profile without getting a duplicate error.
- Student Login: We added a password field with proper validation and hashing to allow students to securely log in to their accounts.
- System Notifications: We added success and error messages so users can easily know whether their actions were completed successfully or need to be corrected.

## Reflection ##

Developing the AuroraCampus Student Registration System helped me understand that validation is an important part of creating a good web application. At first, I thought validation was mainly about making sure that required fields were filled out. However, while working on the project, I realized that it also helps prevent wrong, incomplete, and duplicate information from being saved. For example, checking the Student ID and email helps prevent duplicate accounts, while validating the phone number makes sure that only the correct type of input is accepted.

I also learned that handling user input is not always easy because users can make mistakes. They might leave a field empty, enter the wrong information, or upload an incorrect file. Because of this, I learned that the system should always check the information before saving it to the database. I also learned how useful Laravel’s validation features are in making this process easier. Keeping the information that the user already entered after a validation error was also important because it saves them from having to fill out the entire form again.

Another lesson I learned was the importance of server-side validation. Client-side validation is helpful because it can show errors immediately, but it should not be the only protection. Server-side validation checks the data before it is processed or saved, making it more reliable and harder to bypass. This is especially important when handling student information.

I also realized that file security is important when allowing users to upload images. The system needs to check the file type and size to prevent invalid or potentially harmful files from being uploaded. This also helps prevent unnecessary use of storage space.

Lastly, I learned that registration systems are useful in real-world organizations such as schools, companies, hospitals, and government offices. They help keep records organized, reduce manual work, and make information easier to manage.

Overall, working on AuroraCampus taught me that creating a registration system is more than just making a form. It also requires proper validation, security, accurate data, and a user-friendly experience. This project gave me a better understanding of how the things I learned in Laravel can be applied to a real-world system.

## References ##

1. **Laravel Documentation**
   - *Validation Rules & Customization*: https://laravel.com/docs/11.x/validation
   - *Eloquent ORM & Attribute Casting*: https://laravel.com/docs/11.x/eloquent
   - *Database Migrations & Schema Builder*: https://laravel.com/docs/11.x/migrations
   - *File Storage & Public Uploads*: https://laravel.com/docs/11.x/filesystem
   - *Session Management & Flash Alerts*: https://laravel.com/docs/11.x/session
   - *Security, Password Hashing & CSRF Protection*: https://laravel.com/docs/11.x/hashing

2. **PHP Official Documentation**
   - *PHP Manual & Language Reference*: https://www.php.net/manual/en/
   - *Password Hashing Functions (Bcrypt/Argon2)*: https://www.php.net/manual/en/book.password.php

3. **Database Design & SQL Standards**
   - *MySQL 8.0 Reference Manual (Integrity Constraints & Indexing)*: https://dev.mysql.com/doc/refman/8.0/en/constraints.html
   - *Database Normalization & Entity Relationship Modeling*: https://www.geeksforgeeks.org/entity-relationship-diagram-in-dbms/

4. **Web Development & Security Best Practices**
   - *Mozilla Developer Network (MDN) – Web Form Validation*: https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation
   - *OWASP Foundation – Input Validation & File Upload Security Cheat Sheet*: https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html

