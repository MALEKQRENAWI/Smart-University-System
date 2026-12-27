# Smart University System

A university student portal built with **PHP, HTML, CSS and MySQL**. It is designed as an academic PBL project and can be run locally with XAMPP.

## Features

- Student registration and secure password hashing
- Login and session-based authentication
- Student dashboard and profile
- Course catalog and course enrollment/drop
- Student grades page
- Weekly schedule based on enrolled courses
- Admin panel to add courses, publish grades and view students
- Responsive layout for desktop and mobile

## Technology

- PHP (server-side)
- HTML5
- CSS3
- MySQL
- PDO prepared statements

## Run locally with XAMPP

1. Install [XAMPP](https://www.apachefriends.org/).
2. Copy this repository folder into `C:\xampp\htdocs\Smart_University`.
3. Start **Apache** and **MySQL** in XAMPP.
4. Open `http://localhost/phpmyadmin`.
5. Import `database.sql`.
6. Check the database credentials in `config.php` (default XAMPP: user `root`, empty password).
7. Open `http://localhost/Smart_University/`.
8. Register a student account and sign in.

## Make an administrator account

1. Register an account through the website.
2. Open phpMyAdmin and select the `smart_university` database.
3. Open the SQL tab and run the following query, replacing the email:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

4. Sign out and sign in again. The Admin Panel link will appear.

## GitHub

This repository contains the PHP source code and database setup file. GitHub stores and versions the code, but **GitHub Pages does not execute PHP or MySQL**. To run the application, use XAMPP locally or deploy it to a PHP/MySQL hosting provider.

## Project structure

```text
Smart_University/
├── assets/
│   └── style.css
├── includes/
│   ├── functions.php
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── admin.php
├── config.php
├── courses.php
├── dashboard.php
├── database.sql
├── grades.php
├── index.php
├── logout.php
├── my_courses.php
├── profile.php
├── register.php
├── schedule.php
└── README.md
```

## Notes

- Course and schedule records are sample data inserted by `database.sql`.
- Grades are published by an administrator through the Admin Panel.
- Configure `config.php` for your own local or hosting database.
- Do not commit real database passwords or private credentials to GitHub.
