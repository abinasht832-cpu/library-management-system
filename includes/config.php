<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'library_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;padding:40px;background:#fee2e2;color:#dc2626;border-radius:8px;margin:20px;'>
        <h2>⚠️ Database Connection Failed</h2>
        <p>" . $conn->connect_error . "</p>
        <p><strong>Steps to fix:</strong></p>
        <ol>
            <li>Make sure XAMPP/WAMP is running (Apache + MySQL)</li>
            <li>Import <code>database.sql</code> in phpMyAdmin</li>
            <li>Update DB_USER and DB_PASS in <code>includes/config.php</code></li>
        </ol>
    </div>");
}

// Set charset
$conn->set_charset("utf8mb4");

// Site settings
define('SITE_NAME', 'LibraryMS');
define('BASE_URL', 'http://localhost/library_system/');
define('FINE_PER_DAY', 5); // NPR per day
define('MAX_BOOKS', 3);
define('LOAN_DAYS', 14);

session_start();
?>
