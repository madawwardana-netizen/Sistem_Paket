<?php
// ============================================
// LAPORAN - laporan.php
// Menampilkan laporan pengiriman dengan filter
// ============================================

$page_title = "Laporan";
require_once '../config/koneksi.php';
include 'header.php';

// Variabel filter
$dari_tanggal = isset($_GET['dari_tanggal']) ? $_GET['dari_tanggal'] : '';
$sampai_tanggal = isset($_GET['sampai_tanggal']) ? $_GET['sampai_tanggal'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Query dasar
$query = "SELECT p.*, u.nama as nama_kurir FROM paket p 
          LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
          LEFT JOIN users u ON k.id_user = u.id_user
          WHERE 1=1";

// Tambahkan filter tanggal
if (!empty($dari_tanggal)) {
    $dari_tanggal_db = date('Y-m-d', strtotime($dari_tanggal)) . ' 00:00:00';
    $query .= " AND p.created_at >= '$dari_tanggal_db'";
}

if (!empty($sampai_tanggal)) {
    $sampai_tanggal_db = date('Y-m-d', strtotime($sampai_tanggal)) . ' 23:59:59';
    $query .= " AND p.created_at <= '$sampai_tanggal_db'";
}

// Tambahkan filter status
if (!empty($filter_status)) {
    $query .= " AND p.status = '$filter_status'";
}

$query .= " ORDER BY p.created_at DESC";

$result_laporan = $koneksi->query($query);

// Hitung statistik dari hasil filter
$total_paket = $result_laporan->num_rows;
$total_terkirim = 0;
$total_diantar = 0;
$total_pending = 0;
$total_gagal = 0;

// Reset pointer
$result_laporan->data_seek(0);
while ($paket = $result_laporan->fetch_assoc()) {
    if ($paket['status'] == 'terkirim') $total_terkirim++;
    elseif ($paket['status'] == 'diantar') $total_diantar++;
    elseif ($paket['status'] == 'pending') $total_pending++;
    elseif ($paket['status'] == 'gagal') $total_gagal++;
}

// Reset pointer lagi untuk ditampilkan
$result_laporan->data_seek(0);
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-file-pdf"></i> Laporan Pengiriman
    </h1>
    <p style="color: #6b7280;">Buat laporan pengiriman dengan filter tanggal</p>
</div>

<!-- Filter Card -->
<div class="card mb-20">
    <div class="card-header">
        <h2>Filter Laporan</h2>
    </div>
    <div class="card-body">
        <form method="GET" action="laporan.php">
            <div class="form-row">
                <div class="form-group">
                    <label for="dari_tanggal">Dari Tanggal</label>
                    <input 
                        type="date" 
                        id="dari_tanggal" 
                        name="dari_tanggal" 
                        class="form-control"
                        value="<?php echo $dari_tanggal; ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="sampai_tanggal">Sampai Tanggal</label>
                    <input 
                        type="date" 
                        id="sampai_tanggal" 
                        name="sampai_tanggal" 
                        class="form-control"
                        value="<?php echo $sampai_tanggal; ?>"
                    >
                </div>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" <?php echo $filter_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="diantar" <?php echo $filter_status == 'diantar' ? 'selected' : ''; ?>>Diantar</option>
                    <option value="terkirim" <?php echo $filter_status == 'terkirim' ? 'selected' : ''; ?>>Terkirim</option>
                    <option value="gagal" <?php echo $filter_status == 'gagal' ? 'selected' : ''; ?>>Gagal</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="laporan.php" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
                <button type="button" class="btn btn-info" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Statistik -->
<div class="row">
    <div class="stat-box">
        <h3>Total Paket</h3>
        <div class="value"><?php echo $total_paket; ?></div>
    </div>
    
    <div class="stat-box success">
        <h3>Terkirim</h3>
        <div class="value"><?php echo $total_terkirim; ?></div>
    </div>
    
    <div class="stat-box info" style="border-left-color: #3b82f6;">
        <h3>Diantar</h3>
        <div class="value" style="color: #3b82f6;"><?php echo $total_diantar; ?></div>
    </div>
    
    <div class="stat-box warning">
        <h3>Pending</h3>
        <div class="value"><?php echo $total_pending; ?></div>
    </div>
    
    <div class="stat-box danger">
        <h3>Gagal</h3>
        <div class="value"><?php echo $total_gagal; ?></div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Data Laporan</h2>
    </div>
    <div class="card-body">
        <?php if ($result_laporan->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Penerima</th>
                            <th>Alamat</th>
                            <th>Kurir</th>
                            <th>Status</th>
                            <th>Berat (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $result_laporan->data_seek(0);
                        while ($laporan = $result_laporan->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($laporan['created_at'])); ?></td>
                                <td><?php echo $laporan['nama_penerima']; ?></td>
                                <td><?php echo substr($laporan['alamat'], 0, 30) . '...'; ?></td>
                                <td><?php echo $laporan['nama_kurir'] ? $laporan['nama_kurir'] : '-'; ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        if ($laporan['status'] == 'pending') echo 'warning';
                                        elseif ($laporan['status'] == 'diantar') echo 'info';
                                        elseif ($laporan['status'] == 'terkirim') echo 'success';
                                        else echo 'danger';
                                    ?>">
                                        <?php echo ucfirst($laporan['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $laporan['berat']; ?></td>
                            </tr>
                        <?php $no++; endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; padding: 20px; color: #6b7280;">
                <i class="fas fa-inbox"></i> Tidak ada data laporan
            </p>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Style untuk print */
    @media print {
        header, .btn, .form-group, .form-row {
            display: none;
        }
        
        body {
            background: white;
        }
        
        .card {
            box-shadow: none;
            page-break-inside: avoid;
        }
    }
</style>

<?php include 'footer.php'; ?>
