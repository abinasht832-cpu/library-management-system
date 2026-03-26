<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Reports';

$total_books = $conn->query("SELECT COUNT(*) c FROM books")->fetch_assoc()['c'];
$total_students = $conn->query("SELECT COUNT(*) c FROM users WHERE role='student'")->fetch_assoc()['c'];
$total_issued = $conn->query("SELECT COUNT(*) c FROM book_issues")->fetch_assoc()['c'];
$currently_issued = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE status='issued'")->fetch_assoc()['c'];
$overdue = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE status='issued' AND due_date < CURDATE()")->fetch_assoc()['c'];
$returned = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE status='returned'")->fetch_assoc()['c'];
$total_fines = $conn->query("SELECT COALESCE(SUM(fine_amount),0) t FROM book_issues")->fetch_assoc()['t'];
$fines_paid = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM fine_payments")->fetch_assoc()['t'];

// Top borrowed books
$top_books = $conn->query("SELECT b.title, b.author, COUNT(bi.id) as times FROM book_issues bi JOIN books b ON bi.book_id=b.id GROUP BY bi.book_id ORDER BY times DESC LIMIT 5");

include '../includes/header.php';
?>
<div class="page-header"><h1>Library Reports</h1></div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-book"></i></div><div class="stat-info"><div class="stat-value"><?= $total_books ?></div><div class="stat-label">Total Books</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-users"></i></div><div class="stat-info"><div class="stat-value"><?= $total_students ?></div><div class="stat-label">Students</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-exchange-alt"></i></div><div class="stat-info"><div class="stat-value"><?= $total_issued ?></div><div class="stat-label">Total Issues</div></div></div>
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-book-reader"></i></div><div class="stat-info"><div class="stat-value"><?= $currently_issued ?></div><div class="stat-label">Currently Issued</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-clock"></i></div><div class="stat-info"><div class="stat-value"><?= $overdue ?></div><div class="stat-label">Overdue</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-undo"></i></div><div class="stat-info"><div class="stat-value"><?= $returned ?></div><div class="stat-label">Returned</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-rupee-sign"></i></div><div class="stat-info"><div class="stat-value">NPR <?= number_format($total_fines) ?></div><div class="stat-label">Total Fines</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value">NPR <?= number_format($fines_paid) ?></div><div class="stat-label">Fines Collected</div></div></div>
</div>

<div class="card" style="margin-top:20px">
    <div class="card-header"><h2>Top 5 Most Borrowed Books</h2></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Rank</th><th>Title</th><th>Author</th><th>Times Borrowed</th></tr></thead>
            <tbody>
            <?php $rank=1; while($b = $top_books->fetch_assoc()): ?>
            <tr>
                <td><strong>#<?= $rank++ ?></strong></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><span class="badge badge-info"><?= $b['times'] ?> times</span></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
