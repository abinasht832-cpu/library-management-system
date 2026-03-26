<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireLogin();
$page_title = 'My Profile';

$uid  = $_SESSION['user_id'];
$user = getUser($conn, $uid);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $name  = sanitize($conn, $_POST['name']);
        $phone = sanitize($conn, $_POST['phone']);
        $address = sanitize($conn, $_POST['address']);
        $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id=$uid");
        $_SESSION['name'] = $name;
        setFlash('success', 'Profile updated.');
    } elseif ($action === 'password') {
        $old = $_POST['old_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        if (!password_verify($old, $user['password'])) {
            setFlash('error', 'Current password is incorrect.');
        } elseif ($new !== $confirm) {
            setFlash('error', 'New passwords do not match.');
        } elseif (strlen($new) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hashed' WHERE id=$uid");
            setFlash('success', 'Password changed successfully.');
        }
    }
    header("Location: profile.php"); exit();
}

include 'includes/header.php';
?>
<?php showFlash(); ?>

<div class="page-header"><div><h1>My Profile</h1><p>Manage your account information</p></div></div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;align-items:start">

<div class="card">
    <div class="card-header"><h2><i class="fas fa-user" style="color:var(--accent);margin-right:8px"></i>Profile Information</h2></div>
    <div class="card-body">
        <div style="text-align:center;margin-bottom:24px">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:white;font-size:32px;margin-bottom:12px">
                <i class="fas fa-user"></i>
            </div>
            <div style="font-family:var(--font-display);font-size:20px;font-weight:600;color:var(--primary)"><?= htmlspecialchars($user['name']) ?></div>
            <div style="margin-top:6px"><span class="badge role-<?= $user['role'] ?>" style="background:<?= $user['role']==='admin'?'#fef3c7':($user['role']==='librarian'?'#dbeafe':'#d1fae5') ?>;color:<?= $user['role']==='admin'?'#92400e':($user['role']==='librarian'?'#1e40af':'#065f46') ?>;font-size:12px;padding:4px 12px"><?= ucfirst($user['role']) ?></span></div>
            <?php if ($user['student_id']): ?>
            <div style="font-size:13px;color:var(--text-muted);margin-top:6px">ID: <?= $user['student_id'] ?></div>
            <?php endif; ?>
        </div>

        <form method="POST">
            <input type="hidden" name="action" value="update">
            <div class="form-group"><label>Full Name *</label><input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></div>
            <div class="form-group"><label>Email</label><input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f9f9f9;color:var(--text-muted)"></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($user['phone']??'') ?>"></div>
            <div class="form-group"><label>Address</label><textarea name="address" rows="2"><?= htmlspecialchars($user['address']??'') ?></textarea></div>
            <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2><i class="fas fa-lock" style="color:var(--accent);margin-right:8px"></i>Change Password</h2></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="password">
            <div class="form-group"><label>Current Password *</label><input type="password" name="old_password" required placeholder="Enter current password"></div>
            <div class="form-group"><label>New Password *</label><input type="password" name="new_password" required placeholder="Min 6 characters"></div>
            <div class="form-group"><label>Confirm New Password *</label><input type="password" name="confirm_password" required placeholder="Repeat new password"></div>
            <div class="form-actions"><button type="submit" class="btn btn-accent"><i class="fas fa-key"></i> Change Password</button></div>
        </form>
    </div>
</div>

</div>

<?php include 'includes/footer.php'; ?>
