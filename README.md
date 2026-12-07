# Student Management System (PHP & MySQL)

A simple, responsive, and beginner-friendly Student Management System built using **Core PHP, MySQL, HTML, CSS, and JavaScript**.

This project demonstrates how PHP can interact with a MySQL database to perform CRUD operations (Create, Read, Update, and Delete), validate user input, search records, and display student information through a web interface.

## About the Project

The Student Management System helps manage student records through a simple dashboard.

Users can add new students, view all registered students, update existing information, delete records, and search for students by name or ID.

This project was developed as a practical learning project to understand PHP fundamentals and database connectivity.

## Features

- **Dashboard:** View student records and total student count.
- **Add Student:** Register students with name, email, phone number, and course.
- **View Students:** Display all student records in a table.
- **Edit Student:** Update existing student information.
- **Delete Student:** Remove student records.
- **Search Student:** Search records using student name or ID.
- **Form Validation:** Validate required fields and email and phone number formats.
- **Prepared Statements:** Use prepared SQL statements for database operations.
- **Responsive UI:** Dashboard, forms, and tables adapt to different screen sizes.
- **Reusable Components:** Shared sidebar using PHP includes.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development and server-side logic |
| MySQL | Database management |
| HTML5 | Web page structure |
| CSS3 | Styling, responsive layout, and transitions |
| JavaScript | Client-side interactions |
| XAMPP | Local development environment |
| VS Code | Code editor |

## Project Structure

```text
Student-Management-System/
│
├── css/
│   └── style.css
│
├── includes/
│   └── sidebar.php
│
├── add_student.php
├── view_students.php
├── edit_student.php
├── delete_student.php
├── search.php
├── db_connect.php
│
├── README.md
└── .gitignore
```

## Installation and Setup

Follow these steps to run the project on your computer.

### 1. Install XAMPP

Download and install XAMPP.

Start the following services from the XAMPP Control Panel:

- Apache
- MySQL

### 2. Clone or Download the Project

Clone the repository into your XAMPP `htdocs` folder.

```bash
git clone YOUR_REPOSITORY_URL
```

Alternatively, download the project ZIP and extract it into:

```text
C:\xampp\htdocs\
```

### 3. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database named:

```sql
student_management
```

Select the database and execute:

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Configure Database Connection

Open `db_connect.php` and configure your database credentials:

```php
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "student_management";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Database connection failed.");
}

?>
```

Update these values if your MySQL configuration is different.

### 5. Run the Project

Open your browser and visit:

```text
http://localhost/Student-Management-System/view_students.php
```

You can now start managing student records.

## PHP Concepts Demonstrated

This project demonstrates practical usage of the following PHP concepts:

- PHP variables and data types.
- Conditional statements.
- Loops.
- GET and POST methods.
- Superglobals such as `$_GET` and `$_POST`.
- PHP form handling.
- PHP includes and reusable components.
- MySQL database connectivity using MySQLi.
- Prepared statements.
- Data insertion, retrieval, updating, and deletion.
- Input validation using PHP functions.
- Output escaping using `htmlspecialchars()`.
- Redirects using the `header()` function.

## Database Information

**Database Name:** `student_management`

**Table Name:** `students`

| Column | Data Type | Description |
|---|---|---|
| id | INT | Unique student ID |
| name | VARCHAR(100) | Student name |
| email | VARCHAR(100) | Student email |
| phone | VARCHAR(15) | Student phone number |
| course | VARCHAR(100) | Student course |
| created_at | TIMESTAMP | Record creation date |

## Learning Objectives

Through this project, I practiced:

- Connecting PHP applications with MySQL databases.
- Implementing CRUD operations.
- Writing SQL queries.
- Handling and validating form data.
- Using prepared statements.
- Organizing PHP code into reusable components.
- Designing responsive web interfaces.
- Understanding how frontend and backend components work together.

## Future Improvements

Possible improvements for future versions:

- Admin login and authentication.
- Role-based access control.
- CSRF protection.
- Pagination.
- Advanced search and filtering.
- Export student records to CSV or PDF.
- Student profile pictures.
- Improved reporting and analytics.

## Author

**Developed independently as a PHP and MySQL learning project.**

## Copyright and Ownership

**Copyright © 2026. All Rights Reserved.**

This project and its original source code, design, documentation, and other original materials are the intellectual property of the author.

No permission is granted to copy, reproduce, redistribute, modify, publish, or commercially use this project or its original materials without prior written permission from the copyright owner, except where otherwise required by applicable law.

This repository is published for portfolio presentation, educational demonstration, and showcasing development skills.

**All rights reserved.**