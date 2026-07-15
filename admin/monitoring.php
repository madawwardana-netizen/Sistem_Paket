<?php
// ============================================
// MONITORING - monitoring.php
// Untuk memonitor semua pengiriman paket
// ============================================

$page_title = "Monitoring";
require_once '../config/koneksi.php';
include 'header.php';

// Filter status (jika ada)
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Query untuk menampilkan semua paket dengan data kurir
if (!empty($filter_status)) {
    $query_monitoring = "SELECT p.*, k.kendaraan, k.plat_nomor, u.nama as nama_kurir 
                         FROM paket p 
                         LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
                         LEFT JOIN users u ON k.id_user = u.id_user
                         WHERE p.status = ?
                         ORDER BY p.created_at DESC";
    $stmt = $koneksi->prepare($query_monitoring);
    $stmt->bind_param("s", $filter_status);
    $stmt->execute();
    $result_monitoring = $stmt->get_result();
} else {
    $query_monitoring = "SELECT p.*, k.kendaraan, k.plat_nomor, u.nama as nama_kurir 
                         FROM paket p 
                         LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
                         LEFT JOIN users u ON k.id_user = u.id_user
                         ORDER BY p.created_at DESC";
    $result_monitoring = $koneksi->query($query_monitoring);
}
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-eye"></i> Monitoring Pengiriman
    </h1>
    <p style="color: #6b7280;">Pantau semua pengiriman paket secara real-time</p>
</div>

<!-- Filter Status -->
<div class="card mb-20">
    <div class="card-body">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="monitoring.php" class="btn btn-<?php echo empty($filter_status) ? 'primary' : 'secondary'; ?>">
                <i class="fas fa-list"></i> Semua
            </a>
            <a href="monitoring.php?status=pending" class="btn btn-<?php echo $filter_status == 'pending' ? 'primary' : 'secondary'; ?>">
                <i class="fas fa-clock"></i> Pending
            </a>
            <a href="monitoring.php?status=diantar" class="btn btn-<?php echo $filter_status == 'diantar' ? 'primary' : 'secondary'; ?>">
                <i class="fas fa-truck"></i> Diantar
            </a>
            <a href="monitoring.php?status=terkirim" class="btn btn-<?php echo $filter_status == 'terkirim' ? 'primary' : 'secondary'; ?>">
                <i class="fas fa-check-circle"></i> Terkirim
            </a>
            <a href="monitoring.php?status=gagal" class="btn btn-<?php echo $filter_status == 'gagal' ? 'primary' : 'secondary'; ?>">
                <i class="fas fa-times-circle"></i> Gagal
            </a>
        </div>
    </div>
</div>

<!-- Tabel Monitoring -->
<div class="card">
    <div class="card-header">
        <h2>Data Pengiriman</h2>
    </div>
    <div class="card-body">
        <?php if ($result_monitoring->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penerima</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Kurir</th>
                            <th>Kendaraan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($paket = $result_monitoring->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $paket['nama_penerima']; ?></td>
                                <td><?php echo substr($paket['alamat'], 0, 25) . '...'; ?></td>
                                <td><?php echo $paket['no_hp_penerima']; ?></td>
                                <td><?php echo $paket['nama_kurir'] ? $paket['nama_kurir'] : '<em style="color: #6b7280;">-</em>'; ?></td>
                                <td><?php echo $paket['kendaraan'] ? $paket['kendaraan'] : '<em style="color: #6b7280;">-</em>'; ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        if ($paket['status'] == 'pending') echo 'warning';
                                        elseif ($paket['status'] == 'diantar') echo 'info';
                                        elseif ($paket['status'] == 'terkirim') echo 'success';
                                        else echo 'danger';
                                    ?>">
                                        <?php echo ucfirst($paket['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($paket['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(<?php echo $paket['id_paket']; ?>, '<?php echo addslashes($paket['nama_penerima']); ?>', '<?php echo addslashes($paket['alamat']); ?>', '<?php echo $paket['no_hp_penerima']; ?>', <?php echo $paket['berat']; ?>, '<?php echo $paket['status']; ?>', '<?php echo $paket['nama_kurir'] ? addslashes($paket['nama_kurir']) : '-'; ?>', '<?php echo $paket['plat_nomor'] ? $paket['plat_nomor'] : '-'; ?>')">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        <?php $no++; endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; padding: 20px; color: #6b7280;">
                <i class="fas fa-inbox"></i> Tidak ada data pengiriman
            </p>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Paket -->
<div id="modalDetail" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2>Detail Paket</h2>
            <button onclick="closeModalDetail()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <div class="modal-body">
            <div style="display: grid; gap: 15px;">
                <div>
                    <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Nama Penerima</label>
                    <p id="detail_nama" style="font-size: 16px; font-weight: 600; margin: 5px 0 0 0;"></p>
                </div>
                
                <div>
                    <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Alamat</label>
                    <p id="detail_alamat" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">No HP</label>
                        <p id="detail_no_hp" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                    </div>
                    <div>
                        <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Berat (kg)</label>
                        <p id="detail_berat" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Status</label>
                        <p id="detail_status" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                    </div>
                    <div>
                        <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Kurir</label>
                        <p id="detail_kurir" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                    </div>
                </div>
                
                <div>
                    <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Plat Nomor</label>
                    <p id="detail_plat" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModalDetail()">Tutup</button>
        </div>
    </div>
</div>

<script>
function showDetail(id, nama, alamat, no_hp, berat, status, kurir, plat) {
    document.getElementById('detail_nama').textContent = nama;
    document.getElementById('detail_alamat').textContent = alamat;
    document.getElementById('detail_no_hp').textContent = no_hp;
    document.getElementById('detail_berat').textContent = berat;
    
    // Status badge
    let status_badge = '';
    if (status == 'pending') status_badge = '<span class="badge badge-warning">Pending</span>';
    else if (status == 'diantar') status_badge = '<span class="badge badge-info">Diantar</span>';
    else if (status == 'terkirim') status_badge = '<span class="badge badge-success">Terkirim</span>';
    else status_badge = '<span class="badge badge-danger">Gagal</span>';
    
    document.getElementById('detail_status').innerHTML = status_badge;
    document.getElementById('detail_kurir').textContent = kurir;
    document.getElementById('detail_plat').textContent = plat;
    
    document.getElementById('modalDetail').classList.add('active');
}

function closeModalDetail() {
    document.getElementById('modalDetail').classList.remove('active');
}

window.onclick = function(event) {
    let modal = document.getElementById('modalDetail');
    if (event.target == modal) {
        modal.classList.remove('active');
    }
}
</script>

<?php include 'footer.php'; ?>
