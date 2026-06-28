# Student Registration System

A full-stack student registration web application built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features
- Modern responsive landing page
- Student registration form with validation
- Admin login with password hashing and session management
- Protected admin dashboard
- Search and filter students by name, course, and status
- Enrollment status management (Enrolled / Pending / Rejected)
- Real-time stat cards (Total, Enrolled, Pending, Rejected)
- Student detail view modal
- Delete student records
- Pagination

## Tech Stack
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL

## How to Run
1. Clone this repo into your web server root folder
   (e.g. `UniServerZ/www/` or `htdocs/`)
2. Open MySQL and create a database named `student_registration`
3. Import the `db_scripts.sql` file into your database
4. Open `api/db_config.php` and update with your credentials:
```php
   $dbHost = "localhost";
   $dbUser = "root";
   $dbPass = "your_password_here";
   $dbName = "student_registration";
```
5. Visit `http://localhost/StudentRegistration/index.html`
6. To create your first admin account visit:
   `http://localhost/StudentRegistration/create_admin.php`
   then delete that file immediately after

## Project Structure




## Screenshots
Coming soon

## Author
Built by [Michael Nworji] —  Solo Project - Fresh Grad Student in B.Scs Computer Science
