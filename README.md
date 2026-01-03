# Coaching / Tuition Class Management System

A simple, effective PHP + MySQL web application to manage students, batches, attendance, and fees for a coaching institute.

## Prerequisites
- **XAMPP** (or any PHP/MySQL stack)
- PHP 8.0 or higher
- MySQL / MariaDB

## Installation Instructions

1. **Setup Database**
   - Open **phpMyAdmin** (usually `http://localhost/phpmyadmin`).
   - Create a new database named `coaching_db`.
   - Import the `database.sql` file located in this folder.
   
2. **Configure Connection**
   - The file `config.php` contains the database connection settings.
   - If you use a password for root or a different user, update `config.php` accordingly.

3. **Run the Application**
   - Open your browser and visit:  
     `http://localhost/CoachingCenter/`
   
4. **Login Credentials**
   - **Username:** `admin`
   - **Password:** `password`
   - (You can change the password later directly in the database using MD5/Bcrypt hash, currently it is set to a bcrypt hash of 'password')

## Features
- **Dashboard**: Quick view of total students, active batches, and daily attendance.
- **Students**: Add, edit, delete, and search student records.
- **Batches**: create classes/batches and assign students to them.
- **Attendance**: Date-wise and batch-wise attendance marking.
- **Fees**: Record fee payments (Cash, UPI, etc.) and view history.
- **Reports**: View financial summary and attendance trends.

## File Structure
- `includes/`: Shared header, footer, sidebar.
- `students/`: Student management scripts.
- `batches/`: Batch management scripts.
- `attendance/`: Attendance marking scripts.
- `fees/`: Fee collection scripts.
- `reports/`: Reporting scripts.
- `database.sql`: Database schema.
- `config.php`: Database connection.

---
*Created for lightweight, offline-first usage.*
