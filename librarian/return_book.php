<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('librarian');
$page_title = 'Return Book';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_id = intval($_POST['issue_id']);
    $return_date = sanitize($conn, $_POST['return_date']);

    $issue = $conn->query("SELECT * FROM book_issues WHERE id=$issue_id AND status='issued'")->fetch_assoc();
    if (!$issue) {
        setFlash('error', 'Issue record not found or already returned.');
        header("Location: return_book.php"); exit();
    }

    // Calculate fine
    $fine = 0;
    $due = new DateTime($issue['due_date']);
    $ret = new DateTime($return_date);
    if ($ret > $due) {
        $diff = $ret->diff($due)->days;
        $fine = $diff * FINE_PER_DAY;
    }

    $conn->query("UPDATE book_issues SET status='returned', return_date='$return_date', fine_amount=$fine WHERE id=$issue_id");
    $conn->query("UPDATE books SET available_copies=available_copies+1 WHERE id={$issue['book_id']}");

    if ($fine > 0) {
        setFlash('info', "Book returned. Fine charged: NPR $fine");
    } else {
        setFlash('success', 'Book returned successfully. No fine.');
    }
    header("Location: return_book.php"); exit();
}

// Handle fine payment
if (isset($_POST['pay_fine'])) {
    $issue_id = intval($_POST['issue_id']);
    $amount   = floatval($_POST['amount']);
    $student_id = intval($_POST['student_id']);
    $by = $_SESSION['user_id'];
    $conn->query("UPDATE book_issues SET fine_paid='yes' WHERE id=$issue_id");
    $conn->query("INSERT INTO fine_payments (issue_id,student_id,amount,received_by) VALUES ($issue_id,$student_id,$amount,$by)");
    setFlash('success', "Fine of NPR $amount collected.");
    header("Location: return_book.php"); exit();
}

$search = sanitize($conn, $_GET['search'] ?? '');
$where = "WHERE bi.status='issued'";
if ($search) $where .= " AND (u.name LIKE '%$search%' OR u.student_id LIKE '%$search%' OR b.title LIKE '%$search%')";

$issued = $conn->query("SELECT bi.*, b.title as book_title, u.name as student_name, u.student_id as sid FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id $where ORDER BY bi.due_date ASC");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Return Book</h1><p>Process book returns and collect fines</p></div>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:14px 20px">
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search student name, ID, book..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="return_book.php" class="btn btn-outline">Clear</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Currently Issued Books</h2></div>
    <div class="table-wrapper">
        <table>
            <thead><tr>
                <th>#</th><th>Book</th><th>Student</th><th>Issue Date</th><th>Due Date</th><th>Fine</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if ($issued->num_rows === 0): ?>
            <tr><td colspan="7"><div class="empty-state"><i class="fas fa-check-circle"></i><h3>No books currently issued</h3></div></td></tr>
            <?php else: ?>
            <?php while($r = $issued->fetch_assoc()):
                $fine = calculateFine($r['due_date']);
                $is_overdue = strtotime($r['due_date']) < time();
            ?>
            <tr data-due="<?= $r['due_date'] ?>" data-status="issued">
                <td><?= $r['id'] ?></td>
                <td><strong><?= htmlspecialchars($r['book_title']) ?></strong></td>
                <td><?= htmlspecialchars($r['student_name']) ?><br><small style="color:var(--text-muted)"><?= $r['sid'] ?></small></td>
                <td><?= formatDate($r['issue_date']) ?></td>
                <td>
                    <?= formatDate($r['due_date']) ?>
                    <?php if ($is_overdue): ?><br><span class="badge badge-error">OVERDUE</span><?php endif; ?>
                </td>
                <td><?= $fine > 0 ? "<span class='fine-amount'>NPR $fine</span>" : '<span style="color:var(--success)">None</span>' ?></td>
                <td>
                    <button class="btn btn-success btn-sm" onclick="openReturnModal(<?= $r['id'] ?>,'<?= addslashes($r['book_title']) ?>','<?= addslashes($r['student_name']) ?>',$fine,<?= $r['student_id'] ?>)">
                        <i class="fas fa-undo"></i> Return
                    </button>
                </td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Return Modal -->
<div class="modal-backdrop" id="returnModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Process Return</h3>
            <button class="modal-close" onclick="closeModal('returnModal')">×</button>
        </div>
        <form method="POST" id="returnForm">
            <input type="hidden" name="issue_id" id="return_issue_id">
            <div class="modal-body">
                <div style="background:var(--bg);border-radius:8px;padding:14px;margin-bottom:16px">
                    <div style="font-weight:600;font-size:14px" id="modal_book_title"></div>
                    <div style="font-size:13px;color:var(--text-muted)" id="modal_student_name"></div>
                </div>
                <div class="form-group">
                    <label>Return Date *</label>
                    <input type="date" name="return_date" id="return_date" required>
                </div>
                <div id="fine_notice" style="display:none;background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;font-weight:600;margin-top:8px">
                    <i class="fas fa-exclamation-triangle"></i> Fine: NPR <span id="fine_display">0</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('returnModal')">Cancel</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Confirm Return</button>
            </div>
        </form>
    </div>
</div>

<script>
function openReturnModal(issueId, bookTitle, studentName, fine, studentId) {
    document.getElementById('return_issue_id').value = issueId;
    document.getElementById('modal_book_title').textContent = bookTitle;
    document.getElementById('modal_student_name').textContent = studentName;
    document.getElementById('return_date').value = new Date().toISOString().split('T')[0];
    if (fine > 0) {
        document.getElementById('fine_notice').style.display = 'block';
        document.getElementById('fine_display').textContent = fine;
    } else {
        document.getElementById('fine_notice').style.display = 'none';
    }
    openModal('returnModal');
}
</script>

<?php include '../includes/footer.php'; ?>
