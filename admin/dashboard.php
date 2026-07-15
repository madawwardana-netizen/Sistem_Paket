<?php
// ============================================
// DASHBOARD ADMIN - dashboard.php
// Menampilkan statistik dan ringkasan sistem
// ============================================

$page_title = "Dashboard Admin";
require_once '../config/koneksi.php';
include 'header.php';

// Query untuk menghitung total paket
$query_total_paket = "SELECT COUNT(*) AS total FROM paket";
$result_total_paket = $koneksi->query($query_total_paket);
$data_total_paket = $result_total_paket->fetch_assoc();
$total_paket = $data_total_paket['total'];

// Query untuk menghitung paket pending
$query_pending = "SELECT COUNT(*) AS total FROM paket WHERE status = 'pending'";
$result_pending = $koneksi->query($query_pending);
$data_pending = $result_pending->fetch_assoc();
$total_pending = $data_pending['total'];

// Query untuk menghitung paket diantar
$query_diantar = "SELECT COUNT(*) AS total FROM paket WHERE status = 'diantar'";
$result_diantar = $koneksi->query($query_diantar);
$data_diantar = $result_diantar->fetch_assoc();
$total_diantar = $data_diantar['total'];

// Query untuk menghitung paket terkirim
$query_terkirim = "SELECT COUNT(*) AS total FROM paket WHERE status = 'terkirim'";
$result_terkirim = $koneksi->query($query_terkirim);
$data_terkirim = $result_terkirim->fetch_assoc();
$total_terkirim = $data_terkirim['total'];

// Query untuk menghitung paket gagal
$query_gagal = "SELECT COUNT(*) AS total FROM paket WHERE status = 'gagal'";
$result_gagal = $koneksi->query($query_gagal);
$data_gagal = $result_gagal->fetch_assoc();
$total_gagal = $data_gagal['total'];

// Query untuk menghitung total kurir
$query_total_kurir = "SELECT COUNT(*) AS total FROM kurir";
$result_total_kurir = $koneksi->query($query_total_kurir);
$data_total_kurir = $result_total_kurir->fetch_assoc();
$total_kurir = $data_total_kurir['total'];
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-chart-line"></i> Dashboard Admin
    </h1>
    <p style="color: #6b7280;">Selamat datang, <?php echo $_SESSION['nama']; ?></p>
</div>

<!-- Statistik Cards -->
<div class="row">
    <!-- Total Paket -->
    <div class="stat-box">
        <h3><i class="fas fa-cube"></i> Total Paket</h3>
        <div class="value"><?php echo $total_paket; ?></div>
    </div>
    
    <!-- Paket Pending -->
    <div class="stat-box warning">
        <h3><i class="fas fa-clock"></i> Pending</h3>
        <div class="value"><?php echo $total_pending; ?></div>
    </div>
    
    <!-- Paket Diantar -->
    <div class="stat-box info" style="border-left-color: #3b82f6;">
        <h3><i class="fas fa-truck"></i> Diantar</h3>
        <div class="value" style="color: #3b82f6;"><?php echo $total_diantar; ?></div>
    </div>
    
    <!-- Paket Terkirim -->
    <div class="stat-box success">
        <h3><i class="fas fa-check-circle"></i> Terkirim</h3>
        <div class="value"><?php echo $total_terkirim; ?></div>
    </div>
    
    <!-- Paket Gagal -->
    <div class="stat-box danger">
        <h3><i class="fas fa-times-circle"></i> Gagal</h3>
        <div class="value"><?php echo $total_gagal; ?></div>
    </div>
    
    <!-- Total Kurir -->
    <div class="stat-box" style="border-left-color: #8b5cf6;">
        <h3><i class="fas fa-user-tie"></i> Total Kurir</h3>
        <div class="value" style="color: #8b5cf6;"><?php echo $total_kurir; ?></div>
    </div>
</div>

<!-- Statistik Progress Bar (Optional) -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Progress Pengiriman</h2>
    </div>
    <div class="card-body">
        <!-- Progress Terkirim -->
        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span>Terkirim</span>
                <span>
                    <?php 
                    $persen_terkirim = $total_paket > 0 ? ($total_terkirim / $total_paket * 100) : 0;
                    echo round($persen_terkirim, 1) . '%';
                    ?>
                </span>
            </div>
            <div style="width: 100%; height: 20px; background: #e5e7eb; border-radius: 10px; overflow: hidden;">
                <div style="width: <?php echo $persen_terkirim; ?>%; height: 100%; background: #22c55e; transition: all 0.3s;"></div>
            </div>
        </div>
        
        <!-- Progress Diantar -->
        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span>Diantar</span>
                <span>
                    <?php 
                    $persen_diantar = $total_paket > 0 ? ($total_diantar / $total_paket * 100) : 0;
                    echo round($persen_diantar, 1) . '%';
                    ?>
                </span>
            </div>
            <div style="width: 100%; height: 20px; background: #e5e7eb; border-radius: 10px; overflow: hidden;">
                <div style="width: <?php echo $persen_diantar; ?>%; height: 100%; background: #3b82f6; transition: all 0.3s;"></div>
            </div>
        </div>
        
        <!-- Progress Pending -->
        <div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span>Pending</span>
                <span>
                    <?php 
                    $persen_pending = $total_paket > 0 ? ($total_pending / $total_paket * 100) : 0;
                    echo round($persen_pending, 1) . '%';
                    ?>
                </span>
            </div>
            <div style="width: 100%; height: 20px; background: #e5e7eb; border-radius: 10px; overflow: hidden;">
                <div style="width: <?php echo $persen_pending; ?>%; height: 100%; background: #f59e0b; transition: all 0.3s;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links Card -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Menu Cepat</h2>
    </div>
    <div class="card-body">
        <div class="row">
            <a href="paket.php" style="text-decoration: none; color: inherit;">
                <div style="background: var(--primary-light); padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s; hover: transform translateY(-5px);">
                    <i class="fas fa-plus-circle" style="font-size: 32px; color: var(--primary-color); margin-bottom: 10px; display: block;"></i>
                    <strong>Tambah Paket</strong>
                </div>
            </a>
            
            <a href="kurir.php" style="text-decoration: none; color: inherit;">
                <div style="background: #dbeafe; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-user-plus" style="font-size: 32px; color: #3b82f6; margin-bottom: 10px; display: block;"></i>
                    <strong>Tambah Kurir</strong>
                </div>
            </a>
            
            <a href="assign_paket.php" style="text-decoration: none; color: inherit;">
                <div style="background: #fce7f3; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-link" style="font-size: 32px; color: #ec4899; margin-bottom: 10px; display: block;"></i>
                    <strong>Assign Paket</strong>
                </div>
            </a>
            
            <a href="monitoring.php" style="text-decoration: none; color: inherit;">
                <div style="background: #d1fae5; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-eye" style="font-size: 32px; color: #059669; margin-bottom: 10px; display: block;"></i>
                    <strong>Monitoring</strong>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
