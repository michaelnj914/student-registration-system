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
- Settings page with password change functionality
- Reports page with interactive charts (Chart.js)

## Tech Stack
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Charts:** Chart.js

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

## How It Works

### Authentication (Hashing + Salt + Sessions)
Passwords are never stored as plain text. When an admin account is created, 
the password is combined with a secret salt and passed through 
`password_hash()`, producing a one-way hashed value stored in the database. 
On login, the entered password is combined with the same salt and checked 
against the stored hash using `password_verify()` — if it matches, a PHP 
session is started and the admin's username is stored in `$_SESSION['admin']`. 
Every protected page (dashboard, settings, reports) checks for this session 
before granting access. Logging out destroys the session with 
`session_destroy()`.

### Dashboard Data Flow
The dashboard doesn't reload the page to fetch or filter data. Instead, 
JavaScript sends a `fetch()` request to `student_service.php` using a custom 
`apicommand` header (e.g. `get-student-list`). PHP reads the header, runs 
the appropriate SQL query with any search/filter parameters, and returns 
the results as JSON. JavaScript then dynamically builds the table rows from 
that JSON response — keeping the page fast and reload-free.

### Pagination (LIMIT + OFFSET)
Pagination is handled with SQL's `LIMIT` and `OFFSET` keywords. `LIMIT 10` 
returns only 10 rows per request, while `OFFSET` determines where to start 
counting using the formula `OFFSET = (currentPage - 1) * limit`. This means 
the database only sends the exact chunk of data needed for the current page, 
keeping performance fast even as the student list grows.

### Reports & Chart.js
Chart.js only knows how to render data — it doesn't talk to the database 
directly. A `fetch()` call retrieves grouped data from PHP (e.g. 
`SELECT course, COUNT(*) FROM students GROUP BY course`), which returns 
JSON. That JSON is reshaped into `labels` and `data` arrays using 
`.map()`, then passed into Chart.js to render the line, bar, and doughnut 
charts seen on the Reports page.

## Project Structure

## Project Structure

\`\`\`
StudentRegistration/
├── index.html              → Landing page
├── form.html                 → Student registration form
├── login.html                 → Admin login
├── dashboard.php               → Protected admin dashboard
├── settings.php                 → Admin settings (change password)
├── reports.php                   → Reports with charts
├── db_scripts.sql                 → Database schema
├── api/
│   ├── db_config.php                → Database connection
│   ├── student_service.php           → Student CRUD + reports API
│   └── users_service.php              → Admin authentication API
└── assets/
    ├── css/                            → Stylesheets
    │   ├── styles.css
    │   ├── login.css
    │   ├── dashboard.css
    │   ├── settings.css
    │   └── reports.css
    └── js/                              → JavaScript files
        ├── main.js
        ├── login.js
        ├── dashboard.js
        ├── settings.js
        └── reports.js
\`\`\`

## Screenshots
Coming soon

## Author
Built by Michael Nworji — Solo Project — Fresh Grad Student in B.Sc. Computer Science