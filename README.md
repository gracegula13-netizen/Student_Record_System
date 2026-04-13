A modern and professional student management system built with PHP, MySQL, and Bootstrap. This system allows administrators to add, view, edit, and delete student records with a secure login system. It includes a polished UI with dark/teal themes and interactive features.

Features
User Authentication
Secure login system using PHP sessions and password hashing.
Default admin credentials: admin / admin123.
Database-backed user management.
Student Management (CRUD)
Add new students with name, email, and course.
View student details in a responsive modal without leaving the page.
Edit and update student information.
Delete student records with confirmation prompt.
Responsive UI
Modern dark/teal theme for professional dashboard appearance.
Bootstrap-powered layout with responsive forms and tables.
Interactive table with hover effects and buttons for actions.
Security
Passwords are hashed using password_hash() and verified using password_verify().
Prepared statements (PDO) to prevent SQL injection.
Tech Stack
Frontend: HTML, CSS, Bootstrap 5, Font Awesome
Backend: PHP 8+
Database: MySQL / MariaDB
Version Control: Git
Installation
Clone the repository:
git clone https://github.com/gracegula13-netizen/Student_Record_System.git
Set up your local server (XAMPP, Laragon, WAMP) and create a database, e.g., school_db.
Import the database table structure:
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL
);

CREATE TABLE `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `course` VARCHAR(100) NOT NULL
);
Add a default admin user:
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$g4t1a8YVc7Q9O1kHlx3tQe8YX/nx.NKZqBDSHbYiwjH6RGYl6eXkS');

Password: admin123

Update database credentials in db.php:
$host = 'localhost';
$db = 'school_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
Usage
Open the project in your browser: http://localhost/Student_Record_System/login.php
Login with default credentials or your database user.
Add, edit, delete, or view student records using the dashboard.
The View button opens a modal with student details for quick access.
Screenshots
Login Page: Modern dark/teal theme with rounded card.
Dashboard: Responsive table with Add Student form and interactive actions.
View Modal: Shows student details without leaving the page.
