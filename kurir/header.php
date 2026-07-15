<?php
// ============================================
// HEADER/NAVIGASI - KURIR
// Digunakan di halaman kurir
// ============================================

// Cek apakah user sudah login dan role adalah kurir
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'kurir') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Kurir' : 'Kurir'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header/Navbar -->
    <header>
        <div class="navbar container">
            <div class="navbar-brand">
                <i class="fas fa-box"></i>
                Sistem Paket Kurir
            </div>
            
            <ul class="navbar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="paket_saya.php"><i class="fas fa-cube"></i> Paket Saya</a></li>
                <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
            </ul>
            
            <div class="navbar-user">
                <span>
                    <i class="fas fa-user-circle"></i> 
                    <?php echo $_SESSION['nama']; ?>
                </span>
                <a href="../login.php?logout=true" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>
    
    <!-- Wrapper untuk Sidebar + Main Content -->
    <div class="wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboard.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'dashboard.php') ? 'active' : ''; ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="paket_saya.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'paket_saya.php') ? 'active' : ''; ?>">
                        <i class="fas fa-cube"></i> Paket Saya
                    </a>
                </li>
                <li>
                    <a href="update_status.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'update_status.php') ? 'active' : ''; ?>">
                        <i class="fas fa-edit"></i> Update Status
                    </a>
                </li>
                <li>
                    <a href="riwayat.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'riwayat.php') ? 'active' : ''; ?>">
                        <i class="fas fa-history"></i> Riwayat Pengiriman
                    </a>
                </li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
