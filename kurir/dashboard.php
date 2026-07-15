<?php
// ============================================
// DASHBOARD KURIR - dashboard.php
// Menampilkan statistik paket kurir
// ============================================

$page_title = "Dashboard Kurir";
require_once '../config/koneksi.php';
include 'header.php';

// Ambil id_kurir dari user yang login
$id_user = $_SESSION['id_user'];

// Query untuk ambil id_kurir dari user yang login
$query_get_kurir = "SELECT id_kurir FROM kurir WHERE id_user = ?";
$stmt = $koneksi->prepare($query_get_kurir);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result_kurir = $stmt->get_result();
$data_kurir = $result_kurir->fetch_assoc();
$id_kurir = $data_kurir['id_kurir'];
$stmt->close();

// Query untuk menghitung total paket kurir
$query_total = "SELECT COUNT(*) AS total FROM paket WHERE id_kurir = ?";
$stmt = $koneksi->prepare($query_total);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_total = $stmt->get_result();
$data_total = $result_total->fetch_assoc();
$total_paket = $data_total['total'];
$stmt->close();

// Query untuk menghitung paket diantar
$query_diantar = "SELECT COUNT(*) AS total FROM paket WHERE id_kurir = ? AND status = 'diantar'";
$stmt = $koneksi->prepare($query_diantar);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_diantar = $stmt->get_result();
$data_diantar = $result_diantar->fetch_assoc();
$total_diantar = $data_diantar['total'];
$stmt->close();

// Query untuk menghitung paket terkirim
$query_terkirim = "SELECT COUNT(*) AS total FROM paket WHERE id_kurir = ? AND status = 'terkirim'";
$stmt = $koneksi->prepare($query_terkirim);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_terkirim = $stmt->get_result();
$data_terkirim = $result_terkirim->fetch_assoc();
$total_terkirim = $data_terkirim['total'];
$stmt->close();

// Query untuk menghitung paket gagal
$query_gagal = "SELECT COUNT(*) AS total FROM paket WHERE id_kurir = ? AND status = 'gagal'";
$stmt = $koneksi->prepare($query_gagal);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_gagal = $stmt->get_result();
$data_gagal = $result_gagal->fetch_assoc();
$total_gagal = $data_gagal['total'];
$stmt->close();

// Query untuk menghitung paket pending (belum diantar)
$query_pending = "SELECT COUNT(*) AS total FROM paket WHERE id_kurir = ? AND status = 'pending'";
$stmt = $koneksi->prepare($query_pending);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_pending = $stmt->get_result();
$data_pending = $result_pending->fetch_assoc();
$total_pending = $data_pending['total'];
$stmt->close();
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-chart-line"></i> Dashboard Kurir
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
</div>

<!-- Progress Bar -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Progres Pengiriman</h2>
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

<!-- Quick Links -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Menu Cepat</h2>
    </div>
    <div class="card-body">
        <div class="row">
            <a href="paket_saya.php" style="text-decoration: none; color: inherit;">
                <div style="background: var(--primary-light); padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-list" style="font-size: 32px; color: var(--primary-color); margin-bottom: 10px; display: block;"></i>
                    <strong>Lihat Paket Saya</strong>
                </div>
            </a>
            
            <a href="update_status.php" style="text-decoration: none; color: inherit;">
                <div style="background: #fce7f3; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-edit" style="font-size: 32px; color: #ec4899; margin-bottom: 10px; display: block;"></i>
                    <strong>Update Status</strong>
                </div>
            </a>
            
            <a href="riwayat.php" style="text-decoration: none; color: inherit;">
                <div style="background: #d1fae5; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-history" style="font-size: 32px; color: #059669; margin-bottom: 10px; display: block;"></i>
                    <strong>Riwayat</strong>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
