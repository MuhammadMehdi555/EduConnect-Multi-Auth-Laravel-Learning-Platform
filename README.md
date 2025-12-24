# EduConnect – Multi-Auth Laravel Learning Platform

EduConnect is a Laravel-based learning platform designed with separate Admin and Student panels.  
It implements multi-authentication, role-based access, course enrollment, post interaction,  
and a full comment system to simulate real-world educational platforms.

This project is created purely for learning and practice purposes, focusing on clean architecture  
and real-world Laravel concepts.

---

## 🚀 Project Overview

EduConnect consists of **two separate panels**:

- **Admin Panel**
- **Student Panel**

Both panels use **separate authentication systems** and are protected using **middleware**.

---

## 🔐 Authentication System

- Two different authentication systems are implemented:
  - Admin Authentication
  - Student Authentication
- Middleware is used to restrict access based on user roles
- Unauthorized users cannot access protected routes
- Route protection is applied using middleware groups

---

## 👨‍💼 Admin Panel Features

Admin can:

- View all registered students
- Delete students
- Create new courses
- Delete courses
- View all available courses
- Click on a course to see:
  - Which students are enrolled in that course
- Click on a student to see:
  - How many courses the student has enrolled in
- Remove a student from a specific course

---

## 👨‍🎓 Student Panel Features

Student can:

- Register and login using student authentication
- View available courses
- Enroll in courses
- View selected / enrolled courses
- Remove (unenroll) a course
- Create posts related to courses
- View posts created by other students
- Like other students’ posts
- Comment on other students’ posts
- Delete their own posts (if allowed)
- See which courses they have selected

---

## 💬 Student Interaction System

- Students can interact with each other through posts
- Each authenticated student can comment on other students’ posts
- Like and comment features are protected using authentication
- Only logged-in students can perform interactions

---

## 👤 Student Profile System

Each student has a profile where they can:

- Update personal information (name, etc.)
- Create and update profile details such as:
  - Address
  - Profile picture
- Update data stored in the student table
- Upload and update profile image

---

## 🔁 CRUD Operations

CRUD functionality is implemented for:

- Students
- Courses
- Student profiles
- Posts

Both **Resource Controllers** and **Normal Controllers** are used where appropriate.

---

## 🔗 Database Relationships Used

This project uses multiple Laravel relationships:

- One to One
- One to Many
- Many to Many

Examples:
- Student ↔ Profile (One to One)
- Student ↔ Posts (One to Many)
- Student ↔ Courses (Many to Many)

---

## 🧭 Routing System

- Named routes are used for better readability
- Route groups are implemented for:
  - Admin routes
  - Student routes
- Middleware is applied to route groups for access control

---

## 🛠️ Technologies Used

- Laravel
- PHP
- MySQL
- Blade Templates
- HTML
- CSS
- JavaScript
- Laravel Middleware
- Laravel Eloquent Relationships
- Resource Controllers
- Authentication Guards

---

## 🎥 Demo Video

A complete demo video of this project is available on LinkedIn:

🔗 **Video Link:**  
👉 _[https://www.linkedin.com/posts/muhammad-mehdi-7a487435a_laravel-php-backenddevelopment-activity-7409695132687683584-rrHy?utm_source=social_share_send&utm_medium=member_desktop_web&rcm=ACoAAFl5FmwBG0gH4rLFAQEfqtqk_UWTI2EQNXU]_

---

## 📌 Purpose of This Project

This project is built as a **practice project** to strengthen understanding of:

- Laravel authentication
- Middleware
- Role-based access control
- Database relationships
- CRUD operations
- Admin & Student panel workflow
- Student interaction systems (likes & comments)

---

## ✨ Author

**Muhammad Mehdi**  
Frontend & Backend (Laravel) Developer  

- GitHub: https://github.com/MuhammadMehdi555  
- LinkedIn: https://www.linkedin.com/in/muhammad-mehdi-7a487435a/

---

⭐ If you like this project, don’t forget to give it a star!
