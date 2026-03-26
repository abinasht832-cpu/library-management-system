<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('librarian');
$page_title = 'Librarian Dashboard';

$total_books = $conn->query("SELECT COUNT(*) c FROM books")->fetch_assoc()['c'];
$available = $conn->query("SELECT SUM(available_copies) c FROM books")->fetch_assoc()['c'];
$issued_today = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE issue_date=CURDATE()")->fetch_assoc()['c'];
$overdue = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE status='issued' AND due_date < CURDATE()")->fetch_assoc()['c'];
$total_students = $conn->query("SELECT COUNT(*) c FROM users WHERE role='student' AND status='active'")->fetch_assoc()['c'];

$recent = $conn->query("SELECT bi.*, b.title, u.name as student_name FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id ORDER BY bi.created_at DESC LIMIT 6");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-book"></i></div><div class="stat-info"><div class="stat-value"><?= $total_books ?></div><div class="stat-label">Total Books</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value"><?= $available ?></div><div class="stat-label">Available Copies</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-hand-holding-heart"></i></div><div class="stat-info"><div class="stat-value"><?= $issued_today ?></div><div class="stat-label">Issued Today</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-exclamation-circle"></i></div><div class="stat-info"><div class="stat-value"><?= $overdue ?></div><div class="stat-label">Overdue</div></div></div>
    <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-user-graduate"></i></div><div class="stat-info"><div class="stat-value"><?= $total_students ?></div><div class="stat-label">Active Students</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px">
    <a href="issue_book.php" class="card" style="text-decoration:none;padding:24px;display:flex;align-items:center;gap:18px;transition:transform .2s" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
        <div class="stat-icon green" style="width:56px;height:56px;font-size:24px"><i class="fas fa-hand-holding-heart"></i></div>
        <div><div style="font-family:var(--font-display);font-size:18px;font-weight:600;color:var(--primary)">Issue Book</div><div style="color:var(--text-muted);font-size:13px">Assign a book to a student</div></div>
    </a>
    <a href="return_book.php" class="card" style="text-decoration:none;padding:24px;display:flex;align-items:center;gap:18px;transition:transform .2s" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
        <div class="stat-icon orange" style="width:56px;height:56px;font-size:24px"><i class="fas fa-undo"></i></div>
        <div><div style="font-family:var(--font-display);font-size:18px;font-weight:600;color:var(--primary)">Return Book</div><div style="color:var(--text-muted);font-size:13px">Process a book return</div></div>
    </a>
</div>

<div class="card">
    <div class="card-header"><h2>Recent Activity</h2><a href="issue_book.php" class="btn btn-accent btn-sm"><i class="fas fa-plus"></i> Issue Book</a></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Book</th><th>Student</th><th>Issue Date</th><th>Due Date</th><th>Status</th></tr></thead>
            <tbody>
            <?php while($r = $recent->fetch_assoc()):
                $status = ($r['status']==='issued' && strtotime($r['due_date']) < time()) ? 'overdue' : $r['status'];
            ?>
            <tr data-due="<?= $r['due_date'] ?>" data-status="<?= $r['status'] ?>">
                <td><?= htmlspecialchars($r['title']) ?></td>
                <td><?= htmlspecialchars($r['student_name']) ?></td>
                <td><?= formatDate($r['issue_date']) ?></td>
                <td><?= formatDate($r['due_date']) ?></td>
                <td><span class="badge badge-<?= $status==='returned'?'success':($status==='overdue'?'error':'info') ?>"><?= $status ?></span></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
