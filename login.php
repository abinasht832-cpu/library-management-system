<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header("Location: " . getDashboard($_SESSION['role']));
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = sanitize($conn, $_POST['role'] ?? '');

    if (!$email || !$password || !$role) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role=? AND status='active'");
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            header("Location: " . getDashboard($user['role']));
            exit();
        } else {
            $error = 'Invalid credentials or account inactive.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="login-page">
    <div class="login-left">
        <div class="login-logo">📚</div>
        <h1><?= SITE_NAME ?></h1>
        <p>Your complete library management solution for books, students, and beyond.</p>
    </div>
    <div class="login-right">
        <div class="login-box">
            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in to your account to continue</p>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <span><?= htmlspecialchars($error) ?></span>
                <button onclick="this.parentElement.remove()">×</button>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="role-tabs" id="roleTabs">
                    <button type="button" class="role-tab <?= ($_POST['role']??'student')==='student'?'active':'' ?>" onclick="selectRole('student')">
                        <i class="fas fa-user-graduate"></i> Student
                    </button>
                    <button type="button" class="role-tab <?= ($_POST['role']??'')==='librarian'?'active':'' ?>" onclick="selectRole('librarian')">
                        <i class="fas fa-book"></i> Librarian
                    </button>
                    <button type="button" class="role-tab <?= ($_POST['role']??'')==='admin'?'active':'' ?>" onclick="selectRole('admin')">
                        <i class="fas fa-shield-alt"></i> Admin
                    </button>
                </div>
                <input type="hidden" name="role" id="roleInput" value="<?= htmlspecialchars($_POST['role'] ?? 'student') ?>">

                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div style="margin-top:20px;padding-top:18px;border-top:1px solid var(--border);font-size:12px;color:var(--text-muted);">
                <strong>Demo Accounts (password: <code>password</code>)</strong><br>
                Admin: admin@library.com &nbsp;|&nbsp;
                Librarian: librarian@library.com &nbsp;|&nbsp;
                Student: student@library.com
            </div>
        </div>
    </div>
</div>
<script>
function selectRole(role) {
    document.getElementById('roleInput').value = role;
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    event.target.closest('.role-tab').classList.add('active');
}
</script>
</body>
</html>
