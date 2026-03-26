<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');
$page_title = 'My Fines';

$uid = $_SESSION['user_id'];
$fines = $conn->query("SELECT bi.*, b.title as book_title FROM book_issues bi JOIN books b ON bi.book_id=b.id WHERE bi.student_id=$uid AND bi.fine_amount>0 ORDER BY bi.fine_paid ASC, bi.due_date DESC");

$total_pending = $conn->query("SELECT COALESCE(SUM(fine_amount),0) t FROM book_issues WHERE student_id=$uid AND fine_paid='no'")->fetch_assoc()['t'];
$total_paid    = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM fine_payments WHERE student_id=$uid")->fetch_assoc()['t'];

include '../includes/header.php';
?>
<div class="page-header"><div><h1>My Fines</h1><p>View your fine history and pending dues</p></div></div>

<div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info"><div class="stat-value">NPR <?= $total_pending ?></div><div class="stat-label">Pending Fine</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info"><div class="stat-value">NPR <?= $total_paid ?></div><div class="stat-label">Total Paid</div></div>
    </div>
</div>

<?php if ($total_pending > 0): ?>
<div class="alert alert-error" style="margin-bottom:20px">
    <span><i class="fas fa-exclamation-triangle"></i> You have a pending fine of <strong>NPR <?= $total_pending ?></strong>. Please visit the library counter to pay.</span>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h2>Fine History</h2></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Book</th><th>Due Date</th><th>Return Date</th><th>Fine Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php if ($fines->num_rows === 0): ?>
            <tr><td colspan="6"><div class="empty-state"><i class="fas fa-smile"></i><h3>No fines! Great job returning books on time.</h3></div></td></tr>
            <?php else: ?>
            <?php while($f = $fines->fetch_assoc()): ?>
            <tr>
                <td>#<?= $f['id'] ?></td>
                <td><strong><?= htmlspecialchars($f['book_title']) ?></strong></td>
                <td><?= formatDate($f['due_date']) ?></td>
                <td><?= $f['return_date'] ? formatDate($f['return_date']) : '<span style="color:var(--error)">Not Returned</span>' ?></td>
                <td><span class="fine-amount">NPR <?= $f['fine_amount'] ?></span></td>
                <td><span class="badge badge-<?= $f['fine_paid']==='yes'?'success':'error' ?>"><?= $f['fine_paid']==='yes'?'Paid':'Pending' ?></span></td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
