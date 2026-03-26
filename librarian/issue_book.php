<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('librarian');
$page_title = 'Issue Book';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id   = intval($_POST['book_id']);
    $student_id = intval($_POST['student_id']);
    $issue_date = sanitize($conn, $_POST['issue_date']);
    $due_date   = sanitize($conn, $_POST['due_date']);
    $issued_by  = $_SESSION['user_id'];

    // Check book availability
    $book = $conn->query("SELECT * FROM books WHERE id=$book_id")->fetch_assoc();
    if (!$book || $book['available_copies'] < 1) {
        setFlash('error', 'Book not available.');
        header("Location: issue_book.php"); exit();
    }

    // Check student limit
    $active_issues = $conn->query("SELECT COUNT(*) c FROM book_issues WHERE student_id=$student_id AND status='issued'")->fetch_assoc()['c'];
    if ($active_issues >= MAX_BOOKS) {
        setFlash('error', "Student already has $active_issues book(s) issued. Max allowed: " . MAX_BOOKS);
        header("Location: issue_book.php"); exit();
    }

    // Check duplicate
    $dup = $conn->query("SELECT id FROM book_issues WHERE book_id=$book_id AND student_id=$student_id AND status='issued'");
    if ($dup->num_rows > 0) {
        setFlash('error', 'This book is already issued to this student.');
        header("Location: issue_book.php"); exit();
    }

    $conn->query("INSERT INTO book_issues (book_id,student_id,issued_by,issue_date,due_date) VALUES ($book_id,$student_id,$issued_by,'$issue_date','$due_date')");
    $conn->query("UPDATE books SET available_copies=available_copies-1 WHERE id=$book_id");
    setFlash('success', 'Book issued successfully!');
    header("Location: issue_book.php"); exit();
}

$books    = $conn->query("SELECT * FROM books WHERE available_copies>0 ORDER BY title");
$students = $conn->query("SELECT * FROM users WHERE role='student' AND status='active' ORDER BY name");

include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Issue Book</h1><p>Assign a book to a student</p></div>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:22px;align-items:start">
<div class="card">
    <div class="card-header"><h2><i class="fas fa-hand-holding-heart" style="color:var(--accent);margin-right:8px"></i>Issue Form</h2></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>Select Book *</label>
                <select name="book_id" required>
                    <option value="">-- Choose a Book --</option>
                    <?php while($b = $books->fetch_assoc()): ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?> — <?= htmlspecialchars($b['author']) ?> (<?= $b['available_copies'] ?> available)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Select Student *</label>
                <select name="student_id" required>
                    <option value="">-- Choose a Student --</option>
                    <?php while($s = $students->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> (<?= $s['student_id'] ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Issue Date *</label>
                    <input type="date" name="issue_date" id="issue_date" required>
                </div>
                <div class="form-group">
                    <label>Due Date *</label>
                    <input type="date" name="due_date" id="due_date" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-accent"><i class="fas fa-paper-plane"></i> Issue Book</button>
                <a href="dashboard.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div>
    <div class="card" style="margin-bottom:16px">
        <div class="card-header"><h2>Loan Policy</h2></div>
        <div class="card-body" style="font-size:13.5px;line-height:1.9">
            <p><i class="fas fa-calendar-alt" style="color:var(--accent);width:18px"></i> Loan Period: <strong><?= LOAN_DAYS ?> days</strong></p>
            <p><i class="fas fa-rupee-sign" style="color:var(--error);width:18px"></i> Fine: <strong>NPR <?= FINE_PER_DAY ?>/day</strong> overdue</p>
            <p><i class="fas fa-book" style="color:var(--info);width:18px"></i> Max Books: <strong><?= MAX_BOOKS ?> per student</strong></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Recent Issues</h2></div>
        <div class="card-body" style="padding:0">
        <?php
        $recent = $conn->query("SELECT bi.*, b.title, u.name as sname FROM book_issues bi JOIN books b ON bi.book_id=b.id JOIN users u ON bi.student_id=u.id WHERE bi.issued_by={$_SESSION['user_id']} ORDER BY bi.created_at DESC LIMIT 5");
        while($r = $recent->fetch_assoc()):
            $status = ($r['status']==='issued' && strtotime($r['due_date']) < time()) ? 'overdue' : $r['status'];
        ?>
        <div style="padding:12px 18px;border-bottom:1px solid var(--border)">
            <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($r['title']) ?></div>
            <div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($r['sname']) ?> · Due <?= formatDate($r['due_date']) ?></div>
            <span class="badge badge-<?= $status==='returned'?'success':($status==='overdue'?'error':'info') ?>" style="margin-top:4px"><?= $status ?></span>
        </div>
        <?php endwhile; ?>
        </div>
    </div>
</div>
</div>

<?php include '../includes/footer.php'; ?>
