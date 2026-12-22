# Student Complaint Management System

A clean, beginner-friendly, full-stack web application built for a **BS Computer Science (Web Development)** semester project. It allows university students to register, log in, submit complaints, and track resolution progress, while administrators can view all complaints and update their statuses in real time.

---

## Key Features

### Student Features
- **Student Registration:** Create a new student account with encrypted password storage.
- **Student Login & Logout:** Secure session-based authentication.
- **Student Dashboard:** View complaint statistics (Total, Pending, In Progress, Resolved) and recent submissions.
- **Submit Complaint:** Submit complaints with title, category, and detailed description.
- **My Complaints:** View personal complaint history, filter by status, and search complaints.

### Admin Features
- **Admin Login:** Separate administrator login portal.
- **Admin Dashboard:** View overall counts (Total, Pending, In Progress, Resolved complaints).
- **View All Complaints:** See all student complaints along with student names and emails.
- **Update Complaint Status:** Change any complaint's status between `Pending`, `In Progress`, and `Resolved`.
- **Filter & Search:** Filter complaints by status and search live by student name, title, or category.

---

## Technologies Used

| Layer | Technology |
|-------|------------|
| **Frontend** | HTML5, CSS3, JavaScript |
| **Backend** | PHP (Sessions, Password Hashing, Prepared Statements) |
| **Database** | MySQL (`student_complaint_system`) |
| **Local Server** | XAMPP (Apache + MySQL) |
| **Code Editor** | Visual Studio Code (VS Code) |

---

## Project Folder Structure

```text
student_complaint_system/
├── index.php                  # Home page
├── register.php               # Student registration page
├── login.php                  # Student login page
├── logout.php                 # Session logout handler
├── dashboard.php              # Student dashboard
├── submit_complaint.php       # Complaint submission form
├── my_complaints.php          # Student complaint history
├── admin/
│   ├── login.php              # Admin login page
│   ├── dashboard.php          # Admin dashboard (all complaints)
│   └── update_status.php      # Updates complaint status in database
├── config/
│   └── database.php           # MySQL connection & helper functions
├── assets/
│   ├── css/
│   │   └── style.css          # Responsive university-style UI
│   └── js/
│       └── script.js          # Validation, search filter, mobile menu
├── database.sql               # Database schema & demo accounts
└── README.md                  # Project documentation
```

---

## Installation & XAMPP Setup Guide

### Step 1: Install and Start XAMPP
1. Download and install **XAMPP** from [https://www.apachefriends.org](https://www.apachefriends.org).
2. Open the **XAMPP Control Panel**.
3. Click **Start** next to **Apache** and **MySQL** (both should turn green).

### Step 2: Copy Project Files
1. Extract the ZIP archive.
2. Copy the `student_complaint_system` folder into your XAMPP `htdocs` directory:
   - **Windows:** `C:\xampp\htdocs\student_complaint_system`
   - **macOS:** `/Applications/XAMPP/htdocs/student_complaint_system`
   - **Linux:** `/opt/lampp/htdocs/student_complaint_system`

### Step 3: Import the MySQL Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click the **Import** tab at the top menu.
3. Click **Choose File** and select `student_complaint_system/database.sql`.
4. Scroll down and click **Import** (or **Go**).
5. You will see a new database named **`student_complaint_system`** with two tables (`users` and `complaints`) and sample demo records.

> **Note:** By default, `config/database.php` connects with host `localhost`, user `root`, and an empty password `""` (default XAMPP settings). If your MySQL has a custom password, update `$db_pass` in `config/database.php`.

### Step 4: Run the Project
Open your web browser and visit:
```text
http://localhost/student_complaint_system/
```

---

## Demo Login Credentials

### Admin Portal (`http://localhost/student_complaint_system/admin/login.php`)
- **Email:** `admin@university.edu`
- **Password:** `admin123`

### Demo Student Account (`http://localhost/student_complaint_system/login.php`)
- **Email:** `ali@student.edu`
- **Password:** `student123`

*(You can also register brand-new student accounts using the **Register** page!)*

---

## Security Practices Included
- **Password Hashing:** All passwords use PHP `password_hash()` (bcrypt) and `password_verify()`.
- **SQL Injection Prevention:** All database queries with user input use `mysqli` prepared statements (`prepare`, `bind_param`, `execute`).
- **XSS Protection:** All user-supplied output is escaped with `htmlspecialchars()`.
- **Role-Based Session Protection:** Students cannot open Admin pages and Admins cannot submit complaints as Students without proper session roles.
