<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('librarian');
$page_title = 'Fines';

// Handle fine payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'pay') {
    $issue_id   = intval($_POST['issue_id']);
    $student_id = intval($_POST['student_id']);
    $amount     = floatval($_POST['amount']);
    $by         = $_SESSION['user_id'];

    $conn->query("UPDATE book_issues SET fine_paid='yes' WHERE id=$issue_id");
    $conn->query("INSERT INTO fine_payments (issue_id,student_id,amount,received_by) VALUES ($issue_id,$student_id,$amount,$by)");
    setFlash('success', "Fine of NPR $amount collected successfully.");
    header("Location: fines.php"); exit();
}

$fines = $conn->query("SELECT bi.*, b.title as book_title, u.name as student_name, u.student_id as sid FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id WHERE bi.fine_amount>0 ORDER BY bi.fine_paid ASC, bi.due_date ASC");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Fines</h1><p>Collect and manage overdue fines</p></div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Book</th><th>Student</th><th>Due Date</th><th>Return Date</th><th>Fine</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php if ($fines->num_rows === 0): ?>
            <tr><td colspan="8"><div class="empty-state"><i class="fas fa-smile"></i><h3>No fines recorded</h3></div></td></tr>
            <?php else: ?>
            <?php while($f = $fines->fetch_assoc()): ?>
            <tr>
                <td>#<?= $f['id'] ?></td>
                <td><?= htmlspecialchars($f['book_title']) ?></td>
                <td><?= htmlspecialchars($f['student_name']) ?><br><small><?= $f['sid'] ?></small></td>
                <td><?= formatDate($f['due_date']) ?></td>
                <td><?= $f['return_date'] ? formatDate($f['return_date']) : '—' ?></td>
                <td><span class="fine-amount">NPR <?= $f['fine_amount'] ?></span></td>
                <td><span class="badge badge-<?= $f['fine_paid']==='yes'?'success':'error' ?>"><?= $f['fine_paid']==='yes'?'Paid':'Pending' ?></span></td>
                <td>
                    <?php if ($f['fine_paid'] === 'no'): ?>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="pay">
                        <input type="hidden" name="issue_id" value="<?= $f['id'] ?>">
                        <input type="hidden" name="student_id" value="<?= $f['student_id'] ?>">
                        <input type="hidden" name="amount" value="<?= $f['fine_amount'] ?>">
                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Confirm fine payment of NPR <?= $f['fine_amount'] ?>?')">
                            <i class="fas fa-check"></i> Collect
                        </button>
                    </form>
                    <?php else: ?>
                    <span class="badge badge-success">✓ Paid</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
