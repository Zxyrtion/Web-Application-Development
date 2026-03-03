# Email Authentication System

A complete MVC-based PHP application with user registration, email verification, login, and two-factor authentication via OTP.

## Project Structure

Midterm/

 vendor/
 composer.json

 app/
    controllers/
        AuthController.php
   
    models/
        User.php
   
    core/
        Mailer.php
   
    views/
         register.php
         login.php
         verify_email.php
         otp.php
         home.php

 config/
     database.php

 public/
    style.css

 database.sql
 index.php

## Features

1. **User Registration**
   - Validate full name, email, and password
   - Hash passwords using password_hash()
   - Store user data in MySQL database
   - Send email verification link after registration
   
2. **Email Verification**
   - Generate unique verification token
   - Store token in database
   - Account remains inactive until verified
   - Token is removed after use to prevent reuse

3. **Login Module**
   - Users log in with email and password
   - Validate credentials using password_verify()
   - Only verified users can proceed
   - User-friendly error messages

4. **OTP Verification (2FA)**
   - Generate 6-digit OTP code after successful login
   - Send OTP via email
   - OTP expires after 5 minutes
   - Redirect to home page upon correct verification

5. **Home Page**
   - Display welcome message with user's name
   - Show logout button
   - Proper session handling

## Setup Instructions

1. **Database Setup**
   - Import database.sql to create tables
   - Update config/database.php with your credentials

2. **Install Dependencies**
   - Run: `composer install`
   - **Optional:** add Google API client by running `composer require google/apiclient` (or run `composer update` after editing `composer.json`).
     If you encounter security advisory errors, append `--no-security-blocking` to the
     command (e.g. `composer update google/apiclient --no-security-blocking`).

3. **Configure Email**
   - Update SMTP credentials in app/core/Mailer.php
   - For Gmail: use App Password or enable Less Secure Apps

4. **Google OAuth Setup**
   - Create a project in [Google Cloud Console](https://console.cloud.google.com/)
   - Enable **Google+ API** or **OAuth consent screen** for your project
   - Create OAuth credentials (Web application) and set the redirect URI to
     `http://localhost/Midterm%20exam/index.php?action=googleCallback` (adjust path as
     needed)
   - Copy the client ID/secret into `config/google.php`.

6. **Database changes for Google logins**
   - A `google_id` column is now added to the `users` table. It will be `NULL`
     for normal registrations, and saved when a user signs in with Google.
   - If you already have a database, run:
     ```sql
     ALTER TABLE users ADD COLUMN google_id VARCHAR(255) DEFAULT NULL;
     ```
   - When someone logs in via Google the app will automatically create a user
     record (if one doesn’t exist) and store the `google_id` and email in the
     database. You can inspect the `users` table to verify an entry is created.

5. **Start Application**
   - Point web server to this directory
   - Visit: http://localhost/index.php?action=register or `?action=login`

## MVC Architecture

- Models: Handle database operations
- Views: Display user interfaces
- Controllers: Process requests and coordinate
- Core: Utility classes (Mailer)
- Config: Database configuration

## Security

- Password hashing with password_hash()
- Parameterized queries prevent SQL injection
- Email verification prevents unauthorized access
- OTP tokens expire after 5 minutes
- Session-based authentication
