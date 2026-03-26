<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');
$page_title = 'Borrowing History';

$uid = $_SESSION['user_id'];
$history = $conn->query("SELECT bi.*, b.title, b.author, b.category FROM book_issues bi JOIN books b ON bi.book_id=b.id WHERE bi.student_id=$uid ORDER BY bi.created_at DESC");

include '../includes/header.php';
?>
<div class="page-header"><div><h1>Borrowing History</h1><p>All books you've ever borrowed</p></div></div>

<div class="card">
    <div class="card-header"><h2>All Issues (<?= $history->num_rows ?>)</h2></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Book</th><th>Category</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Fine</th><th>Status</th></tr></thead>
            <tbody>
            <?php if ($history->num_rows === 0): ?>
            <tr><td colspan="8"><div class="empty-state"><i class="fas fa-history"></i><h3>No borrowing history yet</h3></div></td></tr>
            <?php else: ?>
            <?php while($b = $history->fetch_assoc()):
                $status = ($b['status']==='issued' && strtotime($b['due_date']) < time()) ? 'overdue' : $b['status'];
            ?>
            <tr data-due="<?= $b['due_date'] ?>" data-status="<?= $b['status'] ?>">
                <td>#<?= $b['id'] ?></td>
                <td><strong><?= htmlspecialchars($b['title']) ?></strong><br><small style="color:var(--text-muted)"><?= htmlspecialchars($b['author']) ?></small></td>
                <td><span class="badge badge-info" style="font-size:11px"><?= $b['category'] ?></span></td>
                <td><?= formatDate($b['issue_date']) ?></td>
                <td><?= formatDate($b['due_date']) ?></td>
                <td><?= $b['return_date'] ? formatDate($b['return_date']) : '—' ?></td>
                <td><?= $b['fine_amount']>0 ? "<span class='fine-amount'>NPR {$b['fine_amount']}</span>" : '—' ?></td>
                <td><span class="badge badge-<?= $status==='returned'?'success':($status==='overdue'?'error':'info') ?>"><?= $status ?></span></td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
