# Student Records Management System

A complete student records CRUD application built with manually implemented PHP MVC architecture, PDO, MySQL, Bootstrap 5, and vanilla JavaScript.

## Features

- Dashboard with total, male, and female student counts
- Responsive student records table
- Search and clear-search controls
- Add, edit, and delete student records
- Server-side validation and PDO prepared statements
- POST-only delete operations with browser confirmation
- Flash notifications and invalid-ID handling
- Custom MVC router and reusable layout components

## Technology

- PHP 8.2 or 8.3
- MySQL or MariaDB
- Apache through XAMPP
- PDO
- HTML5 and CSS3
- Vanilla JavaScript
- Bootstrap 5 and Bootstrap Icons

## Installation

1. Place this folder in `htdocs/student-records`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/school_db.sql`, or create `school_db` manually and run the SQL file.
5. Confirm database credentials in `app/core/Config.php`:

```php
define("DB_HOST", "localhost");
define("DB_NAME", "school_db");
define("DB_USER", "root");
define("DB_PASS", "");
```

6. Open `http://localhost/student-records/public/`.

## Routes

- Dashboard: `http://localhost/student-records/public/`
- Student list: `http://localhost/student-records/public/students`
- Add student: `http://localhost/student-records/public/students/create`
- Edit student: `http://localhost/student-records/public/students/update/5`

Apache rewrite rules are configured in `public/.htaccess`. Adjust `ROOT` in `app/core/Config.php` if the project folder name or deployment path changes.

## Database

The SQL file creates the `school_db` database and `students` table using InnoDB and `utf8mb4_general_ci`. No framework or Composer dependencies are required.
