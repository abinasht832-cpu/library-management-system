<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Book Issues';

$filter = sanitize($conn, $_GET['status'] ?? 'all');
$where = "WHERE 1=1";
if ($filter !== 'all') $where .= " AND bi.status='$filter'";

$issues = $conn->query("SELECT bi.*, b.title as book_title, u.name as student_name, u.student_id, lib.name as librarian_name FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id JOIN users lib ON bi.issued_by=lib.id $where ORDER BY bi.created_at DESC");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Book Issues</h1><p>Track all issued, returned, and overdue books</p></div>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:14px 20px">
        <form method="GET" class="search-bar">
            <select name="status" style="width:auto">
                <option value="all" <?= $filter==='all'?'selected':'' ?>>All Status</option>
                <option value="issued" <?= $filter==='issued'?'selected':'' ?>>Issued</option>
                <option value="returned" <?= $filter==='returned'?'selected':'' ?>>Returned</option>
                <option value="overdue" <?= $filter==='overdue'?'selected':'' ?>>Overdue</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr>
                <th>#</th><th>Book</th><th>Student</th><th>Issued By</th>
                <th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Fine</th><th>Status</th>
            </tr></thead>
            <tbody>
            <?php if ($issues->num_rows === 0): ?>
            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted)">No records found.</td></tr>
            <?php else: ?>
            <?php while($i = $issues->fetch_assoc()):
                $status = ($i['status']==='issued' && strtotime($i['due_date']) < time()) ? 'overdue' : $i['status'];
                $fine = $i['fine_amount'] > 0 ? $i['fine_amount'] : calculateFine($i['due_date']);
            ?>
            <tr data-due="<?= $i['due_date'] ?>" data-status="<?= $i['status'] ?>">
                <td><?= $i['id'] ?></td>
                <td><?= htmlspecialchars($i['book_title']) ?></td>
                <td><?= htmlspecialchars($i['student_name']) ?><br><small style="color:var(--text-muted)"><?= $i['student_id'] ?></small></td>
                <td><?= htmlspecialchars($i['librarian_name']) ?></td>
                <td><?= formatDate($i['issue_date']) ?></td>
                <td><?= formatDate($i['due_date']) ?></td>
                <td><?= $i['return_date'] ? formatDate($i['return_date']) : '—' ?></td>
                <td><?= $fine > 0 ? "<span class='fine-amount'>NPR $fine</span>" : '—' ?></td>
                <td><span class="badge badge-<?= $status==='returned'?'success':($status==='overdue'?'error':'info') ?>"><?= $status ?></span></td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
