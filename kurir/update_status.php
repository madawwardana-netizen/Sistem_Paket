<?php
// ============================================
// UPDATE STATUS - update_status.php
// Kurir dapat mengubah status paket
// ============================================

$page_title = "Update Status";
require_once '../config/koneksi.php';
include 'header.php';

$success_msg = '';
$error_msg = '';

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

// ============================================
// PROSES UPDATE STATUS
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $id_paket = $_POST['id_paket'];
    $status_baru = $_POST['status'];
    $keterangan = trim($_POST['keterangan']);
    
    // Validasi input
    if (empty($status_baru)) {
        $error_msg = 'Pilih status terlebih dahulu!';
    } else {
        // Update status paket
        $stmt_update = $koneksi->prepare("UPDATE paket SET status = ? WHERE id_paket = ? AND id_kurir = ?");
        $stmt_update->bind_param("sii", $status_baru, $id_paket, $id_kurir);
        
        if ($stmt_update->execute()) {
            // Insert ke tabel pengiriman (riwayat)
            $stmt_riwayat = $koneksi->prepare(
                "INSERT INTO pengiriman (id_paket, status, keterangan) 
                 VALUES (?, ?, ?)"
            );
            $stmt_riwayat->bind_param("iss", $id_paket, $status_baru, $keterangan);
            $stmt_riwayat->execute();
            $stmt_riwayat->close();
            
            $success_msg = 'Status paket berhasil diubah!';
        } else {
            $error_msg = 'Gagal mengubah status: ' . $stmt_update->error;
        }
        $stmt_update->close();
    }
}

// ============================================
// PROSES UPLOAD BUKTI PENGIRIMAN
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto'])) {
    $id_paket = $_POST['id_paket'] ?? 0;
    $file = $_FILES['foto'];
    
    // Validasi file
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file_ext, $allowed_ext)) {
        $error_msg = 'Tipe file tidak diizinkan! Hanya JPG, PNG, dan GIF.';
    } elseif ($file['size'] > $max_size) {
        $error_msg = 'Ukuran file terlalu besar! Maksimal 5MB.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error_msg = 'Gagal upload file!';
    } else {
        // Generate nama file unik
        $nama_file = 'bukti_' . $id_paket . '_' . time() . '.' . $file_ext;
        $path_upload = '../uploads/' . $nama_file;
        
        // Pindahkan file ke folder uploads
        if (move_uploaded_file($file['tmp_name'], $path_upload)) {
            // Insert ke database
            $stmt_bukti = $koneksi->prepare(
                "INSERT INTO bukti_pengiriman (id_paket, foto) 
                 VALUES (?, ?)"
            );
            $stmt_bukti->bind_param("is", $id_paket, $nama_file);
            
            if ($stmt_bukti->execute()) {
                $success_msg = 'Bukti pengiriman berhasil diupload!';
            } else {
                $error_msg = 'Gagal menyimpan data bukti: ' . $stmt_bukti->error;
            }
            $stmt_bukti->close();
        } else {
            $error_msg = 'Gagal menyimpan file ke server!';
        }
    }
}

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
        <i class="fas fa-edit"></i> Update Status Paket
    </h1>
    <p style="color: #6b7280;">Ubah status paket pengiriman Anda</p>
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

<!-- Tabel Update Status -->
<div class="card">
    <div class="card-header">
        <h2>Paket untuk Update</h2>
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
                            <th>Status Saat Ini</th>
                            <th>Status Baru</th>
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
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="openModalUpdate(<?php echo $paket['id_paket']; ?>, '<?php echo addslashes($paket['nama_penerima']); ?>', '<?php echo $paket['status']; ?>')">
                                        <i class="fas fa-arrow-right"></i> Ubah
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="openModalUpload(<?php echo $paket['id_paket']; ?>, '<?php echo addslashes($paket['nama_penerima']); ?>')">
                                        <i class="fas fa-cloud-upload-alt"></i> Upload Bukti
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
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Update Status -->
<div id="modalUpdate" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Status Paket</h2>
            <button onclick="closeModalUpdate()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <form method="POST" action="update_status.php">
            <div class="modal-body">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" id="update_id_paket" name="id_paket">
                
                <div class="form-group">
                    <label for="update_nama">Nama Penerima</label>
                    <input 
                        type="text" 
                        id="update_nama" 
                        class="form-control"
                        disabled
                    >
                </div>
                
                <div class="form-group">
                    <label for="update_status_lama">Status Saat Ini</label>
                    <input 
                        type="text" 
                        id="update_status_lama" 
                        class="form-control"
                        disabled
                    >
                </div>
                
                <div class="form-group">
                    <label for="update_status_baru">Status Baru *</label>
                    <select id="update_status_baru" name="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="diantar">Diantar (Sedang Dalam Perjalanan)</option>
                        <option value="terkirim">Terkirim (Sudah Sampai)</option>
                        <option value="gagal">Gagal Pengiriman</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="update_keterangan">Keterangan (Opsional)</label>
                    <textarea 
                        id="update_keterangan" 
                        name="keterangan" 
                        class="form-control" 
                        placeholder="Masukkan keterangan (jika status gagal, tuliskan alasannya)"
                    ></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModalUpdate()">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Upload Bukti -->
<div id="modalUpload" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Upload Bukti Pengiriman</h2>
            <button onclick="closeModalUpload()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <form method="POST" action="update_status.php" enctype="multipart/form-data" id="formUploadBukti">
            <div class="modal-body">
                <input type="hidden" id="upload_id_paket" name="id_paket">
                
                <div class="form-group">
                    <label for="upload_nama">Nama Penerima</label>
                    <input 
                        type="text" 
                        id="upload_nama" 
                        class="form-control"
                        disabled
                    >
                </div>
                
                <div class="form-group">
                    <label for="upload_foto">Foto Bukti Pengiriman *</label>
                    <div style="border: 2px dashed #d1d5db; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer;" onclick="document.getElementById('upload_foto').click();">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: var(--primary-color); margin-bottom: 10px; display: block;"></i>
                        <p>Klik untuk memilih foto atau drag & drop file di sini</p>
                        <p style="font-size: 12px; color: #6b7280;">Format: JPG, PNG (Maksimal 5MB)</p>
                    </div>
                    <input 
                        type="file" 
                        id="upload_foto" 
                        name="foto" 
                        class="form-control" 
                        style="display: none;"
                        accept="image/*"
                        required
                    >
                    <p id="file_preview" style="margin-top: 10px; color: #6b7280; font-size: 12px;"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModalUpload()">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Fungsi modal update status
function openModalUpdate(id, nama, status) {
    document.getElementById('update_id_paket').value = id;
    document.getElementById('update_nama').value = nama;
    document.getElementById('update_status_lama').value = status.charAt(0).toUpperCase() + status.slice(1);
    document.getElementById('modalUpdate').classList.add('active');
}

function closeModalUpdate() {
    document.getElementById('modalUpdate').classList.remove('active');
}

// Fungsi modal upload bukti
function openModalUpload(id, nama) {
    document.getElementById('upload_id_paket').value = id;
    document.getElementById('upload_nama').value = nama;
    document.getElementById('modalUpload').classList.add('active');
}

function closeModalUpload() {
    document.getElementById('modalUpload').classList.remove('active');
    document.getElementById('upload_foto').value = '';
    document.getElementById('file_preview').textContent = '';
}

// Tampilkan nama file yang dipilih
document.getElementById('upload_foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('file_preview').textContent = '✓ File dipilih: ' + file.name;
    }
});

// Close modal ketika klik di luar
window.onclick = function(event) {
    let modalUpdate = document.getElementById('modalUpdate');
    let modalUpload = document.getElementById('modalUpload');
    
    if (event.target == modalUpdate) {
        modalUpdate.classList.remove('active');
    }
    if (event.target == modalUpload) {
        modalUpload.classList.remove('active');
    }
}
</script>

<?php include 'footer.php'; ?>
