<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keys = ['library_name','fine_per_day','max_books_per_student','loan_period_days','currency'];
    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            $v = sanitize($conn, $_POST[$k]);
            $conn->query("UPDATE settings SET setting_value='$v' WHERE setting_key='$k'");
        }
    }
    setFlash('success', 'Settings saved.');
    header("Location: settings.php"); exit();
}

$settings = [];
$res = $conn->query("SELECT * FROM settings");
while($s = $res->fetch_assoc()) $settings[$s['setting_key']] = $s['setting_value'];

include '../includes/header.php';
?>
<?php showFlash(); ?>
<div class="page-header"><h1>Library Settings</h1></div>

<div class="card" style="max-width:600px">
    <div class="card-header"><h2>General Configuration</h2></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group"><label>Library Name</label><input type="text" name="library_name" value="<?= htmlspecialchars($settings['library_name']??'') ?>"></div>
            <div class="form-group"><label>Fine per Day (NPR)</label><input type="number" name="fine_per_day" value="<?= $settings['fine_per_day']??5 ?>" min="0"></div>
            <div class="form-group"><label>Max Books per Student</label><input type="number" name="max_books_per_student" value="<?= $settings['max_books_per_student']??3 ?>" min="1"></div>
            <div class="form-group"><label>Loan Period (Days)</label><input type="number" name="loan_period_days" value="<?= $settings['loan_period_days']??14 ?>" min="1"></div>
            <div class="form-group"><label>Currency</label><input type="text" name="currency" value="<?= htmlspecialchars($settings['currency']??'NPR') ?>"></div>
            <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button></div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
