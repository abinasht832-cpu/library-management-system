<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('librarian');
$page_title = 'Students';

$search = sanitize($conn, $_GET['search'] ?? '');
$where = "WHERE role='student'";
if ($search) $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR student_id LIKE '%$search%')";

$students = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM book_issues bi WHERE bi.student_id=u.id AND bi.status='issued') as active_issues, (SELECT COALESCE(SUM(fine_amount),0) FROM book_issues bi WHERE bi.student_id=u.id AND bi.fine_paid='no') as pending_fine FROM users u $where ORDER BY name");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Students</h1><p>View all registered students</p></div>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:14px 20px">
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search name, email, student ID..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="students.php" class="btn btn-outline">Clear</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Name</th><th>Student ID</th><th>Email</th><th>Phone</th><th>Active Issues</th><th>Pending Fine</th><th>Status</th></tr></thead>
            <tbody>
            <?php if ($students->num_rows === 0): ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">No students found.</td></tr>
            <?php else: ?>
            <?php while($s = $students->fetch_assoc()): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                <td><code><?= $s['student_id'] ?: '—' ?></code></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td><?= $s['phone'] ?: '—' ?></td>
                <td><span class="badge badge-<?= $s['active_issues']>0?'info':'secondary' ?>"><?= $s['active_issues'] ?></span></td>
                <td><?= $s['pending_fine']>0 ? "<span class='fine-amount'>NPR {$s['pending_fine']}</span>" : '<span style="color:var(--success)">None</span>' ?></td>
                <td><span class="badge badge-<?= $s['status']==='active'?'success':'error' ?>"><?= $s['status'] ?></span></td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
