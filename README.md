# PHP Authentication System

## 📌 Project Overview
This project is a complete Login and Registration system developed using Core PHP and MySQL.  
It allows users to create an account, securely store passwords using hashing, login with authentication, and access a protected dashboard using PHP Sessions.

This project demonstrates basic backend development concepts such as:
- Database connectivity
- Form handling
- Password security
- Session management


## 🚀 Features
- User Registration
- Secure Password Hashing (`password_hash`)
- Login Authentication (`password_verify`)
- Session-Based Access Control
- Protected Dashboard Page
- Logout Functionality


## 🛠 Technologies Used
- PHP (Core PHP)
- MySQL
- HTML5
- XAMPP (Apache & MySQL Server)


## 🗄 Database Setup

### Step 1: Create Database
Create a database named: 'holi'


### Step 2: Create Table
Run the following SQL query:

```sql
CREATE TABLE member(
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);



## ⚙ Installation Guide

1. Install XAMPP
2. Start Apache and MySQL from XAMPP Control Panel
3. Copy the project folder into:  C:\xampp\htdocs\

5. Open phpMyAdmin and create the database and table
6. Open browser and run:  http://localhost/your-project-folder-name



## 🔐 Security Implementation
- Passwords are encrypted using `password_hash()`
- Password verification using `password_verify()`
- Session handling using `$_SESSION`
- Redirect protection for dashboard access


## 📂 Project Structure

project-folder/
│── db.php
│── register.php
│── login.php
│── dashboard.php
│── logout.php


## 📖 How It Works

1. User registers with email and password
2. Password is hashed before storing in database
3. During login, password is verified securely
4. Session is created after successful login
5. User is redirected to dashboard
6. Logout destroys the session


## 👨‍💻 Author: Satyendra Nath Bera


## 📌 Future Improvements
- Use Prepared Statements for better security
- Add Email Validation
- Add Password Strength Validation
- Improve UI with CSS
- Add Remember Me Feature
