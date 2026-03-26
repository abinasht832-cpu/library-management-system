<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');
$page_title = 'My Dashboard';

$uid = $_SESSION['user_id'];
$active_books  = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE student_id=$uid AND status='issued'")->fetch_assoc()['c'];
$total_borrowed = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE student_id=$uid")->fetch_assoc()['c'];
$pending_fine  = $conn->query("SELECT COALESCE(SUM(fine_amount),0) c FROM book_issues WHERE student_id=$uid AND fine_paid='no'")->fetch_assoc()['c'];
$overdue_books = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE student_id=$uid AND status='issued' AND due_date < CURDATE()")->fetch_assoc()['c'];

$my_books = $conn->query("SELECT bi.*, b.title, b.author, b.category FROM book_issues bi JOIN books b ON bi.book_id=b.id WHERE bi.student_id=$uid AND bi.status='issued' ORDER BY bi.due_date ASC");

$notices = $conn->query("SELECT n.*, u.name as posted_by_name FROM notices n JOIN users u ON n.posted_by=u.id WHERE n.target_role IN ('all','student') ORDER BY n.created_at DESC LIMIT 4");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div style="margin-bottom:8px">
    <h2 style="font-family:var(--font-display);font-size:22px;color:var(--primary)">Hello, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h2>
    <p style="color:var(--text-muted)">Here's your library activity overview</p>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-book-reader"></i></div><div class="stat-info"><div class="stat-value"><?= $active_books ?></div><div class="stat-label">Books Borrowed</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-history"></i></div><div class="stat-info"><div class="stat-value"><?= $total_borrowed ?></div><div class="stat-label">Total Borrowed</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-exclamation-circle"></i></div><div class="stat-info"><div class="stat-value"><?= $overdue_books ?></div><div class="stat-label">Overdue</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-rupee-sign"></i></div><div class="stat-info"><div class="stat-value">NPR <?= $pending_fine ?></div><div class="stat-label">Pending Fine</div></div></div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book-reader" style="color:var(--accent);margin-right:8px"></i>My Current Books</h2>
            <a href="books.php" class="btn btn-outline btn-sm">Browse More</a>
        </div>
        <?php if ($my_books->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <h3>No books currently borrowed</h3>
            <p style="margin:8px 0 16px">Visit the library to borrow books</p>
            <a href="books.php" class="btn btn-primary">Browse Catalog</a>
        </div>
        <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Book</th><th>Category</th><th>Issue Date</th><th>Due Date</th><th>Fine</th><th>Status</th></tr></thead>
                <tbody>
                <?php while($b = $my_books->fetch_assoc()):
                    $fine = calculateFine($b['due_date']);
                    $is_overdue = strtotime($b['due_date']) < time();
                ?>
                <tr data-due="<?= $b['due_date'] ?>" data-status="issued">
                    <td>
                        <strong><?= htmlspecialchars($b['title']) ?></strong><br>
                        <small style="color:var(--text-muted)"><?= htmlspecialchars($b['author']) ?></small>
                    </td>
                    <td><span class="badge badge-info"><?= $b['category'] ?></span></td>
                    <td><?= formatDate($b['issue_date']) ?></td>
                    <td>
                        <?= formatDate($b['due_date']) ?>
                        <?php if ($is_overdue): ?><br><span class="badge badge-error" style="font-size:10px">OVERDUE</span><?php endif; ?>
                    </td>
                    <td><?= $fine > 0 ? "<span class='fine-amount'>NPR $fine</span>" : '<span style="color:var(--success)">None</span>' ?></td>
                    <td><span class="badge badge-<?= $is_overdue?'error':'info' ?>"><?= $is_overdue?'Overdue':'Active' ?></span></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <div>
        <!-- Notices -->
        <div class="card">
            <div class="card-header"><h2><i class="fas fa-bullhorn" style="color:var(--accent);margin-right:8px"></i>Notices</h2></div>
            <div class="card-body" style="padding:0 16px">
            <?php if ($notices->num_rows === 0): ?>
            <div style="padding:24px 0;text-align:center;color:var(--text-muted);font-size:13px">No notices</div>
            <?php else: ?>
            <?php while($n = $notices->fetch_assoc()): ?>
            <div style="padding:14px 0;border-bottom:1px solid var(--border)">
                <div style="font-weight:600;font-size:13.5px;color:var(--primary);margin-bottom:4px"><?= htmlspecialchars($n['title']) ?></div>
                <div style="font-size:12.5px;color:var(--text-muted);line-height:1.5"><?= htmlspecialchars(substr($n['message'],0,100)) ?></div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:6px"><i class="fas fa-clock"></i> <?= date('d M Y', strtotime($n['created_at'])) ?></div>
            </div>
            <?php endwhile; endif; ?>
            </div>
        </div>

        <!-- Fine Warning -->
        <?php if ($pending_fine > 0): ?>
        <div class="card" style="margin-top:16px;border-left:4px solid var(--error)">
            <div class="card-body" style="padding:16px">
                <div style="font-weight:700;color:var(--error);font-size:15px"><i class="fas fa-exclamation-triangle"></i> Fine Due</div>
                <div style="font-size:13px;margin:8px 0">You have a pending fine of <strong>NPR <?= $pending_fine ?></strong>. Please visit the library to clear it.</div>
                <a href="fines.php" class="btn btn-danger btn-sm">View Details</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
