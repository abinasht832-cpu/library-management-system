<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header("Location: " . getDashboard($_SESSION['role']));
} else {
    header("Location: " . BASE_URL . "login.php");
}
exit();
?>
