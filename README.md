# Student Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: student_db
Main table: students

## Setup
1. Place the project folder in the local web server's document root (for XAMPP, `C:\xampp\htdocs\`).
2. Import database.sql (phpMyAdmin: Import, choose the file, Go). It creates the database, the table and three sample students.
3. Set local credentials and the database name in config.php.
4. Open the local URL below.

## Local URL
http://localhost/student-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Email is validated with FILTER_VALIDATE_EMAIL and year level must be 1 to 4.
