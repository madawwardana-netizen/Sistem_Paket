<?php
// ============================================
// RIWAYAT - riwayat.php
// Menampilkan riwayat pengiriman kurir
// ============================================

$page_title = "Riwayat Pengiriman";
require_once '../config/koneksi.php';
include 'header.php';

// Ambil id_kurir dari user yang login
$id_user = $_SESSION['id_user'];

$query_get_kurir = "SELECT id_kurir FROM kurir WHERE id_user = ?";
$stmt = $koneksi->prepare($query_get_kurir);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result_kurir = $stmt->get_result();
$data_kurir = $result_kurir->fetch_assoc();
$id_kurir = $data_kurir['id_kurir'];
$stmt->close();

// Query untuk ambil paket yang ditugaskan ke kurir dengan riwayat
$query_riwayat = "SELECT p.*, pg.status as riwayat_status, pg.keterangan, pg.tanggal as tanggal_riwayat
                   FROM paket p 
                   LEFT JOIN pengiriman pg ON p.id_paket = pg.id_paket
                   WHERE p.id_kurir = ? 
                   ORDER BY pg.tanggal DESC";
$stmt = $koneksi->prepare($query_riwayat);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_riwayat = $stmt->get_result();
$stmt->close();

// Query untuk ambil paket yang sudah selesai
$query_selesai = "SELECT COUNT(*) AS total FROM paket WHERE id_kurir = ? AND (status = 'terkirim' OR status = 'gagal')";
$stmt = $koneksi->prepare($query_selesai);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_selesai = $stmt->get_result();
$data_selesai = $result_selesai->fetch_assoc();
$total_selesai = $data_selesai['total'];
$stmt->close();
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-history"></i> Riwayat Pengiriman
    </h1>
    <p style="color: #6b7280;">Lihat riwayat pengiriman Anda</p>
</div>

<!-- Statistik -->
<div class="row">
    <div class="stat-box success">
        <h3><i class="fas fa-check-circle"></i> Pengiriman Selesai</h3>
        <div class="value"><?php echo $total_selesai; ?></div>
    </div>
</div>

<!-- Tabel Riwayat -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Data Riwayat Pengiriman</h2>
    </div>
    <div class="card-body">
        <?php if ($result_riwayat->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penerima</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Tanggal Update</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($riwayat = $result_riwayat->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $riwayat['nama_penerima']; ?></td>
                                <td><?php echo substr($riwayat['alamat'], 0, 25) . '...'; ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        if ($riwayat['riwayat_status'] == 'pending') echo 'warning';
                                        elseif ($riwayat['riwayat_status'] == 'diantar') echo 'info';
                                        elseif ($riwayat['riwayat_status'] == 'terkirim') echo 'success';
                                        else echo 'danger';
                                    ?>">
                                        <?php echo ucfirst($riwayat['riwayat_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($riwayat['tanggal_riwayat'])); ?></td>
                                <td>
                                    <?php echo $riwayat['keterangan'] ? substr($riwayat['keterangan'], 0, 30) . '...' : '-'; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(<?php echo $riwayat['id_paket']; ?>, '<?php echo addslashes($riwayat['nama_penerima']); ?>', '<?php echo addslashes($riwayat['alamat']); ?>', '<?php echo $riwayat['no_hp_penerima']; ?>', <?php echo $riwayat['berat']; ?>, '<?php echo $riwayat['riwayat_status']; ?>', '<?php echo addslashes($riwayat['keterangan']); ?>')">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        <?php $no++; endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #6b7280;">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                <p>Belum ada riwayat pengiriman</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Riwayat -->
<div id="modalDetail" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2>Detail Riwayat Pengiriman</h2>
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
                    <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Alamat Lengkap</label>
                    <p id="detail_alamat" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">No HP Penerima</label>
                        <p id="detail_no_hp" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                    </div>
                    <div>
                        <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Berat (kg)</label>
                        <p id="detail_berat" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                    </div>
                </div>
                
                <div>
                    <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Status</label>
                    <p id="detail_status" style="font-size: 14px; margin: 5px 0 0 0;"></p>
                </div>
                
                <div>
                    <label style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Keterangan</label>
                    <p id="detail_keterangan" style="font-size: 14px; margin: 5px 0 0 0; color: #6b7280;"></p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModalDetail()">Tutup</button>
        </div>
    </div>
</div>

<script>
function showDetail(id, nama, alamat, no_hp, berat, status, keterangan) {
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
    document.getElementById('detail_keterangan').textContent = keterangan ? keterangan : '-';
    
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
