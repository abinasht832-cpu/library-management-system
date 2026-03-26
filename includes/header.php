<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — ' . SITE_NAME : SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="role-<?= $role ?>">
<div class="app-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fas fa-book-open"></i></div>
            <span class="brand-name"><?= SITE_NAME ?></span>
        </div>
        <nav class="sidebar-nav">
            <?php if ($role === 'admin'): ?>
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-item <?= $current_page==='dashboard.php'?'active':'' ?>">
                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>admin/users.php" class="nav-item <?= $current_page==='users.php'?'active':'' ?>">
                <i class="fas fa-users"></i><span>Users</span>
            </a>
            <a href="<?= BASE_URL ?>admin/books.php" class="nav-item <?= $current_page==='books.php'?'active':'' ?>">
                <i class="fas fa-book"></i><span>Books</span>
            </a>
            <a href="<?= BASE_URL ?>admin/issues.php" class="nav-item <?= $current_page==='issues.php'?'active':'' ?>">
                <i class="fas fa-exchange-alt"></i><span>Issues</span>
            </a>
            <a href="<?= BASE_URL ?>admin/fines.php" class="nav-item <?= $current_page==='fines.php'?'active':'' ?>">
                <i class="fas fa-rupee-sign"></i><span>Fines</span>
            </a>
            <a href="<?= BASE_URL ?>admin/notices.php" class="nav-item <?= $current_page==='notices.php'?'active':'' ?>">
                <i class="fas fa-bullhorn"></i><span>Notices</span>
            </a>
            <a href="<?= BASE_URL ?>admin/reports.php" class="nav-item <?= $current_page==='reports.php'?'active':'' ?>">
                <i class="fas fa-chart-bar"></i><span>Reports</span>
            </a>
            <a href="<?= BASE_URL ?>admin/settings.php" class="nav-item <?= $current_page==='settings.php'?'active':'' ?>">
                <i class="fas fa-cog"></i><span>Settings</span>
            </a>
            <?php elseif ($role === 'librarian'): ?>
            <a href="<?= BASE_URL ?>librarian/dashboard.php" class="nav-item <?= $current_page==='dashboard.php'?'active':'' ?>">
                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>librarian/books.php" class="nav-item <?= $current_page==='books.php'?'active':'' ?>">
                <i class="fas fa-book"></i><span>Books</span>
            </a>
            <a href="<?= BASE_URL ?>librarian/issue_book.php" class="nav-item <?= $current_page==='issue_book.php'?'active':'' ?>">
                <i class="fas fa-hand-holding-heart"></i><span>Issue Book</span>
            </a>
            <a href="<?= BASE_URL ?>librarian/return_book.php" class="nav-item <?= $current_page==='return_book.php'?'active':'' ?>">
                <i class="fas fa-undo"></i><span>Return Book</span>
            </a>
            <a href="<?= BASE_URL ?>librarian/students.php" class="nav-item <?= $current_page==='students.php'?'active':'' ?>">
                <i class="fas fa-user-graduate"></i><span>Students</span>
            </a>
            <a href="<?= BASE_URL ?>librarian/fines.php" class="nav-item <?= $current_page==='fines.php'?'active':'' ?>">
                <i class="fas fa-rupee-sign"></i><span>Fines</span>
            </a>
            <?php elseif ($role === 'student'): ?>
            <a href="<?= BASE_URL ?>student/dashboard.php" class="nav-item <?= $current_page==='dashboard.php'?'active':'' ?>">
                <i class="fas fa-home"></i><span>Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>student/books.php" class="nav-item <?= $current_page==='books.php'?'active':'' ?>">
                <i class="fas fa-search"></i><span>Browse Books</span>
            </a>
            <a href="<?= BASE_URL ?>student/my_books.php" class="nav-item <?= $current_page==='my_books.php'?'active':'' ?>">
                <i class="fas fa-book-reader"></i><span>My Books</span>
            </a>
            <a href="<?= BASE_URL ?>student/fines.php" class="nav-item <?= $current_page==='fines.php'?'active':'' ?>">
                <i class="fas fa-rupee-sign"></i><span>My Fines</span>
            </a>
            <a href="<?= BASE_URL ?>student/history.php" class="nav-item <?= $current_page==='history.php'?'active':'' ?>">
                <i class="fas fa-history"></i><span>History</span>
            </a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="<?= BASE_URL ?>profile.php" class="nav-item">
                <i class="fas fa-user-circle"></i><span>Profile</span>
            </a>
            <a href="<?= BASE_URL ?>logout.php" class="nav-item nav-logout">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <header class="topbar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title"><?= isset($page_title) ? $page_title : '' ?></div>
            <div class="topbar-right">
                <span class="role-badge role-<?= $role ?>"><?= ucfirst($role) ?></span>
                <span class="user-name"><?= htmlspecialchars($_SESSION['name'] ?? '') ?></span>
                <a href="<?= BASE_URL ?>profile.php" class="avatar-btn">
                    <i class="fas fa-user-circle"></i>
                </a>
            </div>
        </header>
        <div class="page-body">
