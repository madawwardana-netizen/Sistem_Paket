<?php
// ============================================
// INDEX/HOME - index.php
// Redirect ke login atau dashboard
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika user sudah login
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: kurir/dashboard.php");
    }
    exit();
}

// Jika belum login, redirect ke halaman login
header("Location: login.php");
exit();
?>
