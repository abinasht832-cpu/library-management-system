-- Library Management System Database
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','librarian','admin') NOT NULL,
    student_id VARCHAR(20) NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books Table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) UNIQUE NOT NULL,
    category VARCHAR(100) NOT NULL,
    publisher VARCHAR(150) NULL,
    year INT NULL,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    description TEXT NULL,
    cover_image VARCHAR(255) DEFAULT 'default_book.png',
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Book Issues Table
CREATE TABLE book_issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    student_id INT NOT NULL,
    issued_by INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('issued','returned','overdue') DEFAULT 'issued',
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    fine_paid ENUM('yes','no') DEFAULT 'no',
    remarks TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Fine Payments Table
CREATE TABLE fine_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    issue_id INT NOT NULL,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    received_by INT NOT NULL,
    FOREIGN KEY (issue_id) REFERENCES book_issues(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT NULL
);

-- Notices Table
CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    posted_by INT NOT NULL,
    target_role ENUM('all','student','librarian') DEFAULT 'all',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Settings Table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value VARCHAR(255) NOT NULL
);

-- Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('library_name', 'City Public Library'),
('fine_per_day', '5'),
('max_books_per_student', '3'),
('loan_period_days', '14'),
('currency', 'NPR');

-- Default Categories
INSERT INTO categories (name) VALUES
('Fiction'),('Non-Fiction'),('Science'),('Mathematics'),('History'),
('Technology'),('Literature'),('Biography'),('Reference'),('Children');

-- Default Admin
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Default password: password

-- Default Librarian
INSERT INTO users (name, email, password, role, phone) VALUES
('John Librarian', 'librarian@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'librarian', '9800000001');
-- Default password: password

-- Default Student
INSERT INTO users (name, email, password, role, student_id, phone) VALUES
('Jane Student', 'student@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'STU001', '9800000002');
-- Default password: password

-- Sample Books
INSERT INTO books (title, author, isbn, category, publisher, year, total_copies, available_copies, description, added_by) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', '978-0743273565', 'Fiction', 'Scribner', 1925, 5, 5, 'A story of the fabulously wealthy Jay Gatsby.', 1),
('To Kill a Mockingbird', 'Harper Lee', '978-0061935466', 'Fiction', 'HarperCollins', 1960, 3, 3, 'A gripping tale of racial injustice.', 1),
('1984', 'George Orwell', '978-0451524935', 'Fiction', 'Signet Classic', 1949, 4, 4, 'A dystopian social science fiction novel.', 1),
('A Brief History of Time', 'Stephen Hawking', '978-0553380163', 'Science', 'Bantam Books', 1988, 2, 2, 'From the Big Bang to Black Holes.', 1),
('Introduction to Algorithms', 'Thomas H. Cormen', '978-0262033848', 'Technology', 'MIT Press', 2009, 3, 3, 'A comprehensive introduction to algorithms.', 1);
