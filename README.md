# 📚 Library Management System
A full-featured PHP Library Management System with three user roles.

---

## ✅ Features

### 👑 Admin
- Dashboard with stats
- Manage Users (add/toggle/delete students, librarians, admins)
- Manage Books (add/delete)
- View all Book Issues
- Fines overview
- Post Notices
- Reports & Analytics
- System Settings (fine rate, loan period, etc.)

### 📖 Librarian
- Dashboard with quick actions
- Issue books to students
- Process book returns & auto-calculate fines
- Browse/add books
- View student list
- Collect fines

### 🎓 Student
- Personal dashboard
- Browse full book catalog
- View currently borrowed books with due date alerts
- Fine tracking
- Borrowing history

---

## 🚀 Setup Instructions (XAMPP)

### Step 1: Install XAMPP
Download and install from https://www.apachefriends.org/

### Step 2: Place files
Copy the `library_system` folder into:
```
C:\xampp\htdocs\library_system
```

### Step 3: Import Database
1. Start XAMPP → Start **Apache** and **MySQL**
2. Open browser → go to `http://localhost/phpmyadmin`
3. Click **New** → Create database named `library_db`
4. Select `library_db` → click **Import**
5. Choose `database.sql` from the project folder → click **Go**

### Step 4: Configure Database (if needed)
Open `includes/config.php` and update:
```php
define('DB_USER', 'root');    // your MySQL username
define('DB_PASS', '');        // your MySQL password (blank for default XAMPP)
```

### Step 5: Open in Browser
Go to: `http://localhost/library_system`

---

## 🔐 Default Login Credentials
All default passwords are: **`password`**

| Role       | Email                      | Password  |
|------------|---------------------------|-----------|
| Admin      | admin@library.com         | password  |
| Librarian  | librarian@library.com     | password  |
| Student    | student@library.com       | password  |

---

## 📁 Project Structure
```
library_system/
├── index.php              ← Auto-redirects to login
├── login.php              ← Login page (all roles)
├── logout.php             ← Logout
├── profile.php            ← Profile (all roles)
├── unauthorized.php       ← Access denied page
├── database.sql           ← Database setup
├── css/
│   └── style.css          ← Main stylesheet
├── js/
│   └── app.js             ← JavaScript
├── includes/
│   ├── config.php         ← DB config & session
│   ├── functions.php      ← Helper functions
│   ├── header.php         ← Sidebar + topbar
│   └── footer.php         ← Closing tags
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── books.php
│   ├── issues.php
│   ├── fines.php
│   ├── notices.php
│   ├── reports.php
│   └── settings.php
├── librarian/
│   ├── dashboard.php
│   ├── books.php
│   ├── issue_book.php
│   ├── return_book.php
│   ├── students.php
│   └── fines.php
└── student/
    ├── dashboard.php
    ├── books.php
    ├── my_books.php
    ├── fines.php
    └── history.php
```

---

## 💡 Technology Stack
- **Backend:** PHP 7.4+ (MySQLi)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Icons:** Font Awesome 6
- **Fonts:** Google Fonts (Playfair Display + DM Sans)
- **Server:** Apache (XAMPP/WAMP)

---

## 🔧 Configuration Options (config.php)
| Constant | Default | Description |
|----------|---------|-------------|
| FINE_PER_DAY | 5 | Fine in NPR per overdue day |
| MAX_BOOKS | 3 | Max books a student can borrow |
| LOAN_DAYS | 14 | Default loan period in days |

These can also be updated from Admin → Settings panel.
