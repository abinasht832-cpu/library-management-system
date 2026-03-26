<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');
$page_title = 'My Books';

$uid = $_SESSION['user_id'];
$my_books = $conn->query("SELECT bi.*, b.title, b.author, b.isbn, b.category, b.publisher FROM book_issues bi JOIN books b ON bi.book_id=b.id WHERE bi.student_id=$uid AND bi.status='issued' ORDER BY bi.due_date ASC");

include '../includes/header.php';
?>
<div class="page-header"><div><h1>My Books</h1><p>Books currently in your possession</p></div></div>

<?php if ($my_books->num_rows === 0): ?>
<div class="card"><div class="empty-state">
    <i class="fas fa-book-open"></i>
    <h3>No books currently borrowed</h3>
    <p>Ask your librarian to assign a book to you</p>
    <a href="books.php" class="btn btn-primary" style="margin-top:12px">Browse Catalog</a>
</div></div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px">
<?php while($b = $my_books->fetch_assoc()):
    $fine = calculateFine($b['due_date']);
    $is_overdue = strtotime($b['due_date']) < time();
    $days_left = (strtotime($b['due_date']) - time()) / 86400;
?>
<div class="card" style="border-left:4px solid <?= $is_overdue?'var(--error)':($days_left<=3?'var(--warning)':'var(--success)') ?>">
    <div class="card-body">
        <div style="display:flex;gap:14px;align-items:flex-start">
            <div style="width:48px;height:60px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:6px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.4);font-size:22px;flex-shrink:0">
                <i class="fas fa-book"></i>
            </div>
            <div style="flex:1">
                <div style="font-weight:700;font-size:15px;color:var(--primary);line-height:1.3"><?= htmlspecialchars($b['title']) ?></div>
                <div style="font-size:12.5px;color:var(--text-muted);margin-top:3px"><?= htmlspecialchars($b['author']) ?></div>
                <span class="badge badge-info" style="margin-top:6px;font-size:11px"><?= $b['category'] ?></span>
            </div>
        </div>

        <div style="margin-top:16px;display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px">
            <div><span style="color:var(--text-muted)">Issue Date</span><br><strong><?= formatDate($b['issue_date']) ?></strong></div>
            <div><span style="color:var(--text-muted)">Due Date</span><br><strong style="color:<?= $is_overdue?'var(--error)':'inherit' ?>"><?= formatDate($b['due_date']) ?></strong></div>
        </div>

        <div style="margin-top:12px;padding:10px 12px;border-radius:8px;background:<?= $is_overdue?'#fee2e2':($days_left<=3?'#fef3c7':'#d1fae5') ?>;font-size:13px;font-weight:600;color:<?= $is_overdue?'var(--error)':($days_left<=3?'var(--warning)':'var(--success)') ?>">
            <?php if ($is_overdue): ?>
            <i class="fas fa-exclamation-triangle"></i> Overdue by <?= abs(round($days_left)) ?> day(s) · Fine: NPR <?= $fine ?>
            <?php elseif ($days_left <= 3): ?>
            <i class="fas fa-clock"></i> Due in <?= ceil($days_left) ?> day(s) — return soon!
            <?php else: ?>
            <i class="fas fa-check-circle"></i> <?= ceil($days_left) ?> days remaining
            <?php endif; ?>
        </div>

        <?php if ($b['isbn']): ?>
        <div style="margin-top:10px;font-size:11px;color:var(--text-muted)"><i class="fas fa-barcode"></i> <?= $b['isbn'] ?></div>
        <?php endif; ?>
    </div>
</div>
<?php endwhile; ?>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
