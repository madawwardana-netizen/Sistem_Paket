<?php
// ============================================
// PAKET SAYA - paket_saya.php
// Menampilkan paket yang ditugaskan ke kurir
// ============================================

$page_title = "Paket Saya";
require_once '../config/koneksi.php';
include 'header.php';

// Ambil id_kurir dari user yang login
$id_user = $_SESSION['id_user'];

// Query untuk ambil id_kurir
$query_get_kurir = "SELECT id_kurir FROM kurir WHERE id_user = ?";
$stmt = $koneksi->prepare($query_get_kurir);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result_kurir = $stmt->get_result();
$data_kurir = $result_kurir->fetch_assoc();
$id_kurir = $data_kurir['id_kurir'];
$stmt->close();

// Query untuk ambil paket yang ditugaskan ke kurir
$query_paket = "SELECT * FROM paket WHERE id_kurir = ? ORDER BY created_at DESC";
$stmt = $koneksi->prepare($query_paket);
$stmt->bind_param("i", $id_kurir);
$stmt->execute();
$result_paket = $stmt->get_result();
$stmt->close();
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-cube"></i> Paket Saya
    </h1>
    <p style="color: #6b7280;">Daftar paket yang ditugaskan untuk Anda</p>
</div>

<!-- Tabel Paket Saya -->
<div class="card">
    <div class="card-header">
        <h2>Data Paket</h2>
    </div>
    <div class="card-body">
        <?php if ($result_paket->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penerima</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Berat (kg)</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($paket = $result_paket->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $paket['nama_penerima']; ?></td>
                                <td><?php echo substr($paket['alamat'], 0, 30) . '...'; ?></td>
                                <td><?php echo $paket['no_hp_penerima']; ?></td>
                                <td><?php echo $paket['berat']; ?></td>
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
                                <td><?php echo date('d/m/Y H:i', strtotime($paket['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="showDetail(<?php echo $paket['id_paket']; ?>, '<?php echo addslashes($paket['nama_penerima']); ?>', '<?php echo addslashes($paket['alamat']); ?>', '<?php echo $paket['no_hp_penerima']; ?>', <?php echo $paket['berat']; ?>, '<?php echo $paket['status']; ?>')">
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
                <p>Anda belum memiliki paket yang ditugaskan</p>
                <p style="font-size: 12px; margin-top: 10px;">Tunggu admin untuk menugaskan paket kepada Anda</p>
            </div>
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
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModalDetail()">Tutup</button>
        </div>
    </div>
</div>

<script>
function showDetail(id, nama, alamat, no_hp, berat, status) {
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
