<?php
// ============================================
// ASSIGN PAKET KE KURIR - assign_paket.php
// Untuk menugaskan paket kepada kurir
// ============================================

$page_title = "Assign Paket ke Kurir";
require_once '../config/koneksi.php';
include 'header.php';

$success_msg = '';
$error_msg = '';

// ============================================
// PROSES ASSIGN PAKET
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'assign') {
    $id_paket = $_POST['id_paket'];
    $id_kurir = $_POST['id_kurir'];
    
    if (empty($id_kurir)) {
        $error_msg = 'Pilih kurir terlebih dahulu!';
    } else {
        // Update paket dengan kurir yang dipilih
        $stmt = $koneksi->prepare("UPDATE paket SET id_kurir = ? WHERE id_paket = ?");
        $stmt->bind_param("ii", $id_kurir, $id_paket);
        
        if ($stmt->execute()) {
            // Insert ke tabel pengiriman
            $stmt_pengiriman = $koneksi->prepare(
                "INSERT INTO pengiriman (id_paket, status, keterangan) 
                 VALUES (?, 'pending', 'Paket ditugaskan ke kurir')"
            );
            $stmt_pengiriman->bind_param("i", $id_paket);
            $stmt_pengiriman->execute();
            $stmt_pengiriman->close();
            
            $success_msg = 'Paket berhasil ditugaskan ke kurir!';
        } else {
            $error_msg = 'Gagal assign paket: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// ============================================
// AMBIL DATA PAKET YANG BELUM DI-ASSIGN
// ============================================
$query_paket_pending = "SELECT * FROM paket WHERE id_kurir IS NULL ORDER BY created_at DESC";
$result_paket_pending = $koneksi->query($query_paket_pending);

// ============================================
// AMBIL DATA KURIR
// ============================================
$query_kurir = "SELECT k.id_kurir, u.nama FROM kurir k 
                JOIN users u ON k.id_user = u.id_user 
                ORDER BY u.nama ASC";
$result_kurir = $koneksi->query($query_kurir);
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-link"></i> Assign Paket ke Kurir
    </h1>
    <p style="color: #6b7280;">Tugaskan paket kepada kurir</p>
</div>

<!-- Alert Success -->
<?php if (!empty($success_msg)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo $success_msg; ?>
    </div>
<?php endif; ?>

<!-- Alert Error -->
<?php if (!empty($error_msg)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo $error_msg; ?>
    </div>
<?php endif; ?>

<!-- Card Assign Paket -->
<div class="card">
    <div class="card-header">
        <h2>Paket yang Belum di-Assign</h2>
    </div>
    <div class="card-body">
        <?php if ($result_paket_pending->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penerima</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Pilih Kurir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($paket = $result_paket_pending->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $paket['nama_penerima']; ?></td>
                            <td><?php echo substr($paket['alamat'], 0, 30) . '...'; ?></td>
                            <td><?php echo $paket['no_hp_penerima']; ?></td>
                            <td>
                                <form method="POST" action="assign_paket.php" style="display: inline;">
                                    <input type="hidden" name="action" value="assign">
                                    <input type="hidden" name="id_paket" value="<?php echo $paket['id_paket']; ?>">
                                    
                                    <div style="display: flex; gap: 10px;">
                                        <select name="id_kurir" class="form-control" style="flex: 1;" required>
                                            <option value="">-- Pilih Kurir --</option>
                                            <?php 
                                            // Reset pointer untuk query kurir
                                            $result_kurir->data_seek(0);
                                            while ($kurir = $result_kurir->fetch_assoc()): 
                                            ?>
                                                <option value="<?php echo $kurir['id_kurir']; ?>">
                                                    <?php echo $kurir['nama']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                        <button type="submit" class="btn btn-primary" style="flex: 0 0 auto;">
                                            <i class="fas fa-check"></i> Assign
                                        </button>
                                    </div>
                                </form>
                            </td>
                            <td>
                                <a 
                                    href="paket.php?delete=<?php echo $paket['id_paket']; ?>" 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus paket ini?')"
                                >
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php $no++; endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #6b7280;">
                <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 15px; display: block; color: var(--primary-color);"></i>
                <p>Semua paket sudah ditugaskan!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Card Paket yang Sudah di-Assign -->
<div class="card mt-30">
    <div class="card-header">
        <h2>Paket yang Sudah di-Assign</h2>
    </div>
    <div class="card-body">
        <?php 
        // Query untuk paket yang sudah di-assign
        $query_paket_assigned = "SELECT p.*, u.nama as nama_kurir FROM paket p 
                                 LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
                                 LEFT JOIN users u ON k.id_user = u.id_user
                                 WHERE p.id_kurir IS NOT NULL 
                                 ORDER BY p.created_at DESC";
        $result_paket_assigned = $koneksi->query($query_paket_assigned);
        
        if ($result_paket_assigned->num_rows > 0):
        ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penerima</th>
                        <th>Kurir</th>
                        <th>Status</th>
                        <th>Tanggal Assign</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($paket = $result_paket_assigned->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $paket['nama_penerima']; ?></td>
                            <td>
                                <strong><?php echo $paket['nama_kurir']; ?></strong>
                            </td>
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
                        </tr>
                    <?php $no++; endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; padding: 20px; color: #6b7280;">
                <i class="fas fa-inbox"></i> Belum ada paket yang di-assign
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
