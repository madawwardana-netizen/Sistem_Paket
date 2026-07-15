<?php
// ============================================
// KELOLA PAKET - paket.php
// Menampilkan list paket, tambah, edit, hapus
// ============================================

$page_title = "Kelola Paket";
require_once '../config/koneksi.php';
include 'header.php';

// Variabel untuk menyimpan pesan
$success_msg = '';
$error_msg = '';

// ============================================
// PROSES TAMBAH PAKET
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    // Ambil data dari form
    $nama_penerima = trim($_POST['nama_penerima']);
    $alamat = trim($_POST['alamat']);
    $no_hp_penerima = trim($_POST['no_hp_penerima']);
    $berat = trim($_POST['berat']);
    
    // Validasi input
    if (empty($nama_penerima) || empty($alamat) || empty($no_hp_penerima) || empty($berat)) {
        $error_msg = 'Semua field harus diisi!';
    } else {
        // Insert ke database menggunakan prepared statement
        $stmt = $koneksi->prepare(
            "INSERT INTO paket (nama_penerima, alamat, no_hp_penerima, berat, status) 
             VALUES (?, ?, ?, ?, 'pending')"
        );
        $stmt->bind_param("sssd", $nama_penerima, $alamat, $no_hp_penerima, $berat);
        
        if ($stmt->execute()) {
            $success_msg = 'Paket berhasil ditambahkan!';
        } else {
            $error_msg = 'Gagal menambah paket: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// ============================================
// PROSES EDIT PAKET
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id_paket = $_POST['id_paket'];
    $nama_penerima = trim($_POST['nama_penerima']);
    $alamat = trim($_POST['alamat']);
    $no_hp_penerima = trim($_POST['no_hp_penerima']);
    $berat = trim($_POST['berat']);
    
    // Validasi input
    if (empty($nama_penerima) || empty($alamat) || empty($no_hp_penerima) || empty($berat)) {
        $error_msg = 'Semua field harus diisi!';
    } else {
        // Update database
        $stmt = $koneksi->prepare(
            "UPDATE paket SET nama_penerima = ?, alamat = ?, no_hp_penerima = ?, berat = ? 
             WHERE id_paket = ?"
        );
        $stmt->bind_param("sssdi", $nama_penerima, $alamat, $no_hp_penerima, $berat, $id_paket);
        
        if ($stmt->execute()) {
            $success_msg = 'Paket berhasil diubah!';
        } else {
            $error_msg = 'Gagal mengubah paket: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// ============================================
// PROSES HAPUS PAKET
// ============================================
if (isset($_GET['delete'])) {
    $id_paket = $_GET['delete'];
    
    // Delete dari database
    $stmt = $koneksi->prepare("DELETE FROM paket WHERE id_paket = ?");
    $stmt->bind_param("i", $id_paket);
    
    if ($stmt->execute()) {
        $success_msg = 'Paket berhasil dihapus!';
    } else {
        $error_msg = 'Gagal menghapus paket: ' . $stmt->error;
    }
    $stmt->close();
}

// ============================================
// AMBIL DATA PAKET UNTUK DITAMPILKAN
// ============================================
$query_paket = "SELECT * FROM paket ORDER BY created_at DESC";
$result_paket = $koneksi->query($query_paket);
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-cube"></i> Kelola Paket
    </h1>
    <p style="color: #6b7280;">Tambah, edit, atau hapus data paket</p>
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

<!-- Tombol Tambah Paket -->
<div style="margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModalAdd()">
        <i class="fas fa-plus"></i> Tambah Paket
    </button>
</div>

<!-- Tabel Data Paket -->
<div class="card">
    <div class="card-header">
        <h2>Data Paket</h2>
    </div>
    <div class="card-body">
        <?php if ($result_paket->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penerima</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Berat (kg)</th>
                        <th>Status</th>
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
                            <td>
                                <div class="table-actions">
                                    <button 
                                        class="btn btn-sm btn-warning" 
                                        onclick="openModalEdit(<?php echo $paket['id_paket']; ?>, '<?php echo addslashes($paket['nama_penerima']); ?>', '<?php echo addslashes($paket['alamat']); ?>', '<?php echo $paket['no_hp_penerima']; ?>', <?php echo $paket['berat']; ?>)"
                                    >
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <a 
                                        href="paket.php?delete=<?php echo $paket['id_paket']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus paket ini?')"
                                    >
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php $no++; endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; padding: 20px; color: #6b7280;">
                <i class="fas fa-inbox"></i> Belum ada data paket
            </p>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Paket -->
<div id="modalAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Paket Baru</h2>
            <button onclick="closeModalAdd()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <form method="POST" action="paket.php">
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="add_nama_penerima">Nama Penerima</label>
                    <input 
                        type="text" 
                        id="add_nama_penerima" 
                        name="nama_penerima" 
                        class="form-control" 
                        placeholder="Masukkan nama penerima"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="add_alamat">Alamat</label>
                    <textarea 
                        id="add_alamat" 
                        name="alamat" 
                        class="form-control" 
                        placeholder="Masukkan alamat lengkap"
                        required
                    ></textarea>
                </div>
                
                <div class="form-group">
                    <label for="add_no_hp">No HP Penerima</label>
                    <input 
                        type="text" 
                        id="add_no_hp" 
                        name="no_hp_penerima" 
                        class="form-control" 
                        placeholder="Masukkan no HP penerima"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="add_berat">Berat (kg)</label>
                    <input 
                        type="number" 
                        id="add_berat" 
                        name="berat" 
                        class="form-control" 
                        placeholder="Masukkan berat paket"
                        step="0.1"
                        required
                    >
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModalAdd()">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Paket -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Paket</h2>
            <button onclick="closeModalEdit()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <form method="POST" action="paket.php">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id_paket" name="id_paket">
                
                <div class="form-group">
                    <label for="edit_nama_penerima">Nama Penerima</label>
                    <input 
                        type="text" 
                        id="edit_nama_penerima" 
                        name="nama_penerima" 
                        class="form-control" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="edit_alamat">Alamat</label>
                    <textarea 
                        id="edit_alamat" 
                        name="alamat" 
                        class="form-control" 
                        required
                    ></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_no_hp">No HP Penerima</label>
                    <input 
                        type="text" 
                        id="edit_no_hp" 
                        name="no_hp_penerima" 
                        class="form-control" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="edit_berat">Berat (kg)</label>
                    <input 
                        type="number" 
                        id="edit_berat" 
                        name="berat" 
                        class="form-control" 
                        step="0.1"
                        required
                    >
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModalEdit()">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Fungsi modal untuk Tambah Paket
function openModalAdd() {
    document.getElementById('modalAdd').classList.add('active');
}

function closeModalAdd() {
    document.getElementById('modalAdd').classList.remove('active');
}

// Fungsi modal untuk Edit Paket
function openModalEdit(id, nama, alamat, no_hp, berat) {
    document.getElementById('edit_id_paket').value = id;
    document.getElementById('edit_nama_penerima').value = nama;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_no_hp').value = no_hp;
    document.getElementById('edit_berat').value = berat;
    document.getElementById('modalEdit').classList.add('active');
}

function closeModalEdit() {
    document.getElementById('modalEdit').classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    let modalAdd = document.getElementById('modalAdd');
    let modalEdit = document.getElementById('modalEdit');
    
    if (event.target == modalAdd) {
        modalAdd.classList.remove('active');
    }
    if (event.target == modalEdit) {
        modalEdit.classList.remove('active');
    }
}
</script>

<?php include 'footer.php'; ?>
