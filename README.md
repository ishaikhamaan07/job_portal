# 🎓 Job Portal

A simple **Job Portal web application** built with **PHP, MySQL, HTML, CSS, and JavaScript**.  
This project helps **students and freshers** search and apply for jobs, access placement materials, review resumes, and prepare for interviews.

---

## 🚀 Features
- 🔍 **Job Search & Apply** – Browse jobs, search by keyword, and apply with resume upload.
- 📘 **Placement Materials** – Access resources like cheat sheets and interview tips.
- 📝 **Resume Review** – Upload your resume and receive automated improvement tips.
- 🎤 **Interview Prep** – Practice with quiz questions and review core concepts.
- 👨‍💻 **Mock Interviews** – Schedule practice interviews with time slots.

---

## 🛠️ Tech Stack
- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP (XAMPP / Apache)  
- **Database:** MySQL  
- **Environment:** XAMPP (Apache + MySQL)

---

## ⚙️ Installation & Setup

1. Move the project folder to your XAMPP `htdocs` directory.  

2. Start **Apache** & **MySQL** in XAMPP Control Panel.  

3. Import the database:  
   - Open **phpMyAdmin** → Create a DB named `job_portal`.  
   - Import `db.sql` from the project folder.  

4. Configure DB connection in `api/config.php`:  
   ```php
   $DB_HOST = '127.0.0.1';
   $DB_NAME = 'job_portal';
   $DB_USER = 'job_user';    // or your MySQL username
   $DB_PASS = 'JobPortal@123'; // or your MySQL password
