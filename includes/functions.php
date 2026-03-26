<?php
// Auth helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header("Location: " . BASE_URL . "unauthorized.php");
        exit();
    }
}

function getUser($conn, $id) {
    $id = intval($id);
    $res = $conn->query("SELECT * FROM users WHERE id=$id");
    return $res->fetch_assoc();
}

// Sanitize input
function sanitize($conn, $val) {
    return $conn->real_escape_string(htmlspecialchars(trim($val)));
}

// Flash messages
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $cls = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-error' : 'alert-info');
        echo "<div class='alert $cls'><span>" . htmlspecialchars($flash['message']) . "</span><button onclick='this.parentElement.remove()'>×</button></div>";
    }
}

// Calculate fine
function calculateFine($dueDate) {
    $today = new DateTime();
    $due = new DateTime($dueDate);
    if ($today > $due) {
        $diff = $today->diff($due)->days;
        return $diff * FINE_PER_DAY;
    }
    return 0;
}

// Format date
function formatDate($date) {
    if (!$date) return 'N/A';
    return date('d M Y', strtotime($date));
}

// Get dashboard redirect by role
function getDashboard($role) {
    switch($role) {
        case 'admin': return BASE_URL . 'admin/dashboard.php';
        case 'librarian': return BASE_URL . 'librarian/dashboard.php';
        case 'student': return BASE_URL . 'student/dashboard.php';
        default: return BASE_URL . 'login.php';
    }
}
?>
