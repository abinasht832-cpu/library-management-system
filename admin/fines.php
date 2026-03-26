<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Fines Management';

$fines = $conn->query("SELECT bi.*, b.title as book_title, u.name as student_name, u.student_id FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id WHERE bi.fine_amount>0 ORDER BY bi.fine_paid ASC, bi.created_at DESC");

$total_pending = $conn->query("SELECT COALESCE(SUM(fine_amount),0) as t FROM book_issues WHERE fine_paid='no' AND fine_amount>0")->fetch_assoc()['t'];
$total_collected = $conn->query("SELECT COALESCE(SUM(amount),0) as t FROM fine_payments")->fetch_assoc()['t'];

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Fines Management</h1><p>Overview of all fines and payments</p></div>
</div>

<div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info">
            <div class="stat-value">NPR <?= number_format($total_pending) ?></div>
            <div class="stat-label">Pending Fines</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-value">NPR <?= number_format($total_collected) ?></div>
            <div class="stat-label">Total Collected</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Fine Records</h2></div>
    <div class="table-wrapper">
        <table>
            <thead><tr>
                <th>Issue #</th><th>Book</th><th>Student</th><th>Due Date</th><th>Fine Amount</th><th>Status</th>
            </tr></thead>
            <tbody>
            <?php if ($fines->num_rows === 0): ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">No fine records.</td></tr>
            <?php else: ?>
            <?php while($f = $fines->fetch_assoc()): ?>
            <tr>
                <td>#<?= $f['id'] ?></td>
                <td><?= htmlspecialchars($f['book_title']) ?></td>
                <td><?= htmlspecialchars($f['student_name']) ?><br><small><?= $f['student_id'] ?></small></td>
                <td><?= formatDate($f['due_date']) ?></td>
                <td><span class="fine-amount">NPR <?= $f['fine_amount'] ?></span></td>
                <td><span class="badge badge-<?= $f['fine_paid']==='yes'?'success':'error' ?>"><?= $f['fine_paid']==='yes'?'Paid':'Pending' ?></span></td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
