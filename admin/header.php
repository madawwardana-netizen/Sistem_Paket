<?php
// ============================================
// HEADER/NAVIGASI - ADMIN
// Digunakan di halaman admin
// ============================================

// Cek apakah user sudah login dan role adalah admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Admin' : 'Admin'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header/Navbar -->
    <header>
        <div class="navbar container">
            <div class="navbar-brand">
                <i class="fas fa-box"></i>
                Sistem Paket Admin
            </div>
            
            <ul class="navbar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="paket.php"><i class="fas fa-cube"></i> Paket</a></li>
                <li><a href="kurir.php"><i class="fas fa-user-tie"></i> Kurir</a></li>
                <li><a href="monitoring.php"><i class="fas fa-eye"></i> Monitoring</a></li>
                <li><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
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
                    <a href="paket.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'paket.php') ? 'active' : ''; ?>">
                        <i class="fas fa-cube"></i> Kelola Paket
                    </a>
                </li>
                <li>
                    <a href="kurir.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'kurir.php') ? 'active' : ''; ?>">
                        <i class="fas fa-user-tie"></i> Kelola Kurir
                    </a>
                </li>
                <li>
                    <a href="assign_paket.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'assign_paket.php') ? 'active' : ''; ?>">
                        <i class="fas fa-link"></i> Assign Paket
                    </a>
                </li>
                <li>
                    <a href="monitoring.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'monitoring.php') ? 'active' : ''; ?>">
                        <i class="fas fa-eye"></i> Monitoring
                    </a>
                </li>
                <li>
                    <a href="laporan.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'laporan.php') ? 'active' : ''; ?>">
                        <i class="fas fa-file-pdf"></i> Laporan
                    </a>
                </li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
