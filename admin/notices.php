<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Notices';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = sanitize($conn, $_POST['title']);
        $message = sanitize($conn, $_POST['message']);
        $target = sanitize($conn, $_POST['target_role']);
        $by = $_SESSION['user_id'];
        $conn->query("INSERT INTO notices (title,message,posted_by,target_role) VALUES ('$title','$message',$by,'$target')");
        setFlash('success', 'Notice posted.');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM notices WHERE id=$id");
        setFlash('success', 'Notice deleted.');
    }
    header("Location: notices.php"); exit();
}

$notices = $conn->query("SELECT n.*, u.name as by_name FROM notices n JOIN users u ON n.posted_by=u.id ORDER BY n.created_at DESC");
include '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Notices</h1></div>
    <button class="btn btn-primary" onclick="openModal('addNoticeModal')"><i class="fas fa-plus"></i> Post Notice</button>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Title</th><th>Message</th><th>For</th><th>Posted By</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
            <?php if ($notices->num_rows === 0): ?>
            <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">No notices yet.</td></tr>
            <?php else: ?>
            <?php while($n = $notices->fetch_assoc()): ?>
            <tr>
                <td><?= $n['id'] ?></td>
                <td><strong><?= htmlspecialchars($n['title']) ?></strong></td>
                <td><?= htmlspecialchars(substr($n['message'],0,80)) ?>...</td>
                <td><span class="badge badge-info"><?= ucfirst($n['target_role']) ?></span></td>
                <td><?= htmlspecialchars($n['by_name']) ?></td>
                <td><?= date('d M Y', strtotime($n['created_at'])) ?></td>
                <td>
                    <form method="POST" style="display:inline" onsubmit="return confirmDelete()">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $n['id'] ?>">
                        <button class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-backdrop" id="addNoticeModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Post Notice</h3>
            <button class="modal-close" onclick="closeModal('addNoticeModal')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group"><label>Title *</label><input type="text" name="title" required></div>
                <div class="form-group"><label>Message *</label><textarea name="message" rows="4" required></textarea></div>
                <div class="form-group">
                    <label>Target Audience</label>
                    <select name="target_role">
                        <option value="all">Everyone</option>
                        <option value="student">Students Only</option>
                        <option value="librarian">Librarians Only</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addNoticeModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Post</button>
            </div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
