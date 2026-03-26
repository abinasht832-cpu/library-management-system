<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Manage Users';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = sanitize($conn, $_POST['name']);
        $email = sanitize($conn, $_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = sanitize($conn, $_POST['role']);
        $student_id = sanitize($conn, $_POST['student_id'] ?? '');
        $phone = sanitize($conn, $_POST['phone'] ?? '');

        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            setFlash('error', 'Email already exists.');
        } else {
            $conn->query("INSERT INTO users (name,email,password,role,student_id,phone) VALUES ('$name','$email','$password','$role','$student_id','$phone')");
            setFlash('success', 'User added successfully.');
        }
    } elseif ($action === 'toggle') {
        $id = intval($_POST['id']);
        $conn->query("UPDATE users SET status=IF(status='active','inactive','active') WHERE id=$id AND id!=1");
        setFlash('success', 'User status updated.');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        if ($id != 1) {
            $conn->query("DELETE FROM users WHERE id=$id");
            setFlash('success', 'User deleted.');
        }
    }
    header("Location: users.php"); exit();
}

$filter_role = sanitize($conn, $_GET['role'] ?? 'all');
$search = sanitize($conn, $_GET['search'] ?? '');

$where = "WHERE 1=1";
if ($filter_role !== 'all') $where .= " AND role='$filter_role'";
if ($search) $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR student_id LIKE '%$search%')";

$users = $conn->query("SELECT * FROM users $where ORDER BY created_at DESC");
include '../includes/header.php';
?>

<?php showFlash(); ?>

<div class="page-header">
    <div>
        <h1>Manage Users</h1>
        <p>Add and manage students, librarians, and admins</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('addUserModal')">
        <i class="fas fa-plus"></i> Add User
    </button>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:16px 20px">
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search by name, email, ID..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select name="role" style="width:auto">
                <option value="all" <?= $filter_role==='all'?'selected':'' ?>>All Roles</option>
                <option value="student" <?= $filter_role==='student'?'selected':'' ?>>Students</option>
                <option value="librarian" <?= $filter_role==='librarian'?'selected':'' ?>>Librarians</option>
                <option value="admin" <?= $filter_role==='admin'?'selected':'' ?>>Admins</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="users.php" class="btn btn-outline">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrapper">
        <table id="usersTable">
            <thead><tr>
                <th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Student ID</th><th>Phone</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if ($users->num_rows === 0): ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">No users found.</td></tr>
            <?php else: ?>
            <?php while($u = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge role-<?= $u['role'] ?>" style="background:<?= $u['role']==='admin'?'#fef3c7':($u['role']==='librarian'?'#dbeafe':'#d1fae5') ?>;color:<?= $u['role']==='admin'?'#92400e':($u['role']==='librarian'?'#1e40af':'#065f46') ?>"><?= ucfirst($u['role']) ?></span></td>
                <td><?= $u['student_id'] ?: '—' ?></td>
                <td><?= $u['phone'] ?: '—' ?></td>
                <td><span class="badge badge-<?= $u['status']==='active'?'success':'error' ?>"><?= $u['status'] ?></span></td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <button type="submit" class="btn btn-outline btn-sm btn-icon" title="Toggle Status" <?= $u['id']==1?'disabled':'' ?>>
                            <i class="fas fa-toggle-<?= $u['status']==='active'?'on':'off' ?>"></i>
                        </button>
                    </form>
                    <form method="POST" style="display:inline" onsubmit="return confirmDelete(this)">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Delete" <?= $u['id']==1?'disabled':'' ?>>
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal-backdrop" id="addUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New User</h3>
            <button class="modal-close" onclick="closeModal('addUserModal')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group"><label>Full Name *</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Email *</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Password *</label><input type="password" name="password" required placeholder="Min 8 characters"></div>
                    <div class="form-group">
                        <label>Role *</label>
                        <select name="role" required>
                            <option value="student">Student</option>
                            <option value="librarian">Librarian</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Student ID</label><input type="text" name="student_id" placeholder="e.g. STU001"></div>
                    <div class="form-group"><label>Phone</label><input type="text" name="phone"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addUserModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save User</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
