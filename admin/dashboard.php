<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Admin Dashboard';

// Stats
$total_books = $conn->query("SELECT COUNT(*) as c FROM books")->fetch_assoc()['c'];
$total_students = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='student'")->fetch_assoc()['c'];
$total_issued = $conn->query("SELECT COUNT(*) as c FROM book_issues WHERE status='issued'")->fetch_assoc()['c'];
$overdue = $conn->query("SELECT COUNT(*) as c FROM book_issues WHERE status='issued' AND due_date < CURDATE()")->fetch_assoc()['c'];
$total_fines = $conn->query("SELECT COALESCE(SUM(fine_amount),0) as c FROM book_issues WHERE fine_paid='no' AND fine_amount>0")->fetch_assoc()['c'];
$total_librarians = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='librarian'")->fetch_assoc()['c'];

// Recent issues
$recent = $conn->query("SELECT bi.*, b.title, u.name as student_name FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id ORDER BY bi.created_at DESC LIMIT 8");

// Recent notices
$notices = $conn->query("SELECT n.*, u.name as posted_by_name FROM notices n JOIN users u ON n.posted_by=u.id ORDER BY n.created_at DESC LIMIT 4");

include '../includes/header.php';
?>

<?php showFlash(); ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_books ?></div>
            <div class="stat-label">Total Books</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_students ?></div>
            <div class="stat-label">Students</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-exchange-alt"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_issued ?></div>
            <div class="stat-label">Books Issued</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $overdue ?></div>
            <div class="stat-label">Overdue</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info">
            <div class="stat-value">NPR <?= number_format($total_fines) ?></div>
            <div class="stat-label">Pending Fines</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_librarians ?></div>
            <div class="stat-label">Librarians</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">
    <!-- Recent Issues -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-exchange-alt" style="color:var(--accent);margin-right:8px"></i>Recent Issues</h2>
            <a href="issues.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr>
                    <th>Book</th><th>Student</th><th>Issue Date</th><th>Due Date</th><th>Status</th>
                </tr></thead>
                <tbody>
                <?php while($r = $recent->fetch_assoc()): 
                    $fine = calculateFine($r['due_date']);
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

    <!-- Notices -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-bullhorn" style="color:var(--accent);margin-right:8px"></i>Notices</h2>
            <a href="notices.php" class="btn btn-outline btn-sm">Manage</a>
        </div>
        <div class="card-body" style="padding:12px 16px">
            <?php if ($notices->num_rows === 0): ?>
            <div class="empty-state" style="padding:30px 0">
                <i class="fas fa-bullhorn"></i>
                <p>No notices yet</p>
            </div>
            <?php else: ?>
            <?php while($n = $notices->fetch_assoc()): ?>
            <div style="padding:12px 0;border-bottom:1px solid var(--border)">
                <div style="font-weight:600;font-size:13.5px;color:var(--primary);margin-bottom:4px"><?= htmlspecialchars($n['title']) ?></div>
                <div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars(substr($n['message'],0,80)) ?>...</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px"><i class="fas fa-clock"></i> <?= date('d M Y', strtotime($n['created_at'])) ?></div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
