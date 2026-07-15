<?php
// ============================================
// KELOLA KURIR - kurir.php
// Menampilkan list kurir, tambah, edit, hapus
// ============================================

$page_title = "Kelola Kurir";
require_once '../config/koneksi.php';
include 'header.php';

// Variabel untuk menyimpan pesan
$success_msg = '';
$error_msg = '';

// ============================================
// PROSES TAMBAH KURIR
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $kendaraan = trim($_POST['kendaraan']);
    $plat_nomor = trim($_POST['plat_nomor']);
    
    // Validasi input
    if (empty($nama) || empty($username) || empty($password) || empty($kendaraan) || empty($plat_nomor)) {
        $error_msg = 'Semua field harus diisi!';
    } else {
        // Cek apakah username sudah ada
        $check_username = $koneksi->prepare("SELECT id_user FROM users WHERE username = ?");
        $check_username->bind_param("s", $username);
        $check_username->execute();
        $result_check = $check_username->get_result();
        
        if ($result_check->num_rows > 0) {
            $error_msg = 'Username sudah terdaftar!';
        } else {
            // Hash password
            $password_hash = hash('sha256', $password);
            
            // Insert user
            $stmt_user = $koneksi->prepare(
                "INSERT INTO users (nama, username, password, role) 
                 VALUES (?, ?, ?, 'kurir')"
            );
            $stmt_user->bind_param("sss", $nama, $username, $password_hash);
            
            if ($stmt_user->execute()) {
                $id_user = $stmt_user->insert_id;
                
                // Insert kurir
                $stmt_kurir = $koneksi->prepare(
                    "INSERT INTO kurir (id_user, kendaraan, plat_nomor) 
                     VALUES (?, ?, ?)"
                );
                $stmt_kurir->bind_param("iss", $id_user, $kendaraan, $plat_nomor);
                
                if ($stmt_kurir->execute()) {
                    $success_msg = 'Kurir berhasil ditambahkan!';
                } else {
                    $error_msg = 'Gagal menambah kurir: ' . $stmt_kurir->error;
                }
                $stmt_kurir->close();
            } else {
                $error_msg = 'Gagal menambah user: ' . $stmt_user->error;
            }
            $stmt_user->close();
        }
        $check_username->close();
    }
}

// ============================================
// PROSES EDIT KURIR
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id_kurir = $_POST['id_kurir'];
    $id_user = $_POST['id_user'];
    $nama = trim($_POST['nama']);
    $kendaraan = trim($_POST['kendaraan']);
    $plat_nomor = trim($_POST['plat_nomor']);
    
    // Validasi input
    if (empty($nama) || empty($kendaraan) || empty($plat_nomor)) {
        $error_msg = 'Semua field harus diisi!';
    } else {
        // Update user
        $stmt_user = $koneksi->prepare("UPDATE users SET nama = ? WHERE id_user = ?");
        $stmt_user->bind_param("si", $nama, $id_user);
        $stmt_user->execute();
        $stmt_user->close();
        
        // Update kurir
        $stmt_kurir = $koneksi->prepare(
            "UPDATE kurir SET kendaraan = ?, plat_nomor = ? WHERE id_kurir = ?"
        );
        $stmt_kurir->bind_param("ssi", $kendaraan, $plat_nomor, $id_kurir);
        
        if ($stmt_kurir->execute()) {
            $success_msg = 'Kurir berhasil diubah!';
        } else {
            $error_msg = 'Gagal mengubah kurir: ' . $stmt_kurir->error;
        }
        $stmt_kurir->close();
    }
}

// ============================================
// PROSES HAPUS KURIR
// ============================================
if (isset($_GET['delete'])) {
    $id_kurir = $_GET['delete'];
    
    // Ambil id_user dari kurir
    $query_get_user = "SELECT id_user FROM kurir WHERE id_kurir = ?";
    $stmt_get = $koneksi->prepare($query_get_user);
    $stmt_get->bind_param("i", $id_kurir);
    $stmt_get->execute();
    $result_get = $stmt_get->get_result();
    $kurir_data = $result_get->fetch_assoc();
    $id_user = $kurir_data['id_user'];
    $stmt_get->close();
    
    // Delete kurir
    $stmt_delete_kurir = $koneksi->prepare("DELETE FROM kurir WHERE id_kurir = ?");
    $stmt_delete_kurir->bind_param("i", $id_kurir);
    $stmt_delete_kurir->execute();
    $stmt_delete_kurir->close();
    
    // Delete user
    $stmt_delete_user = $koneksi->prepare("DELETE FROM users WHERE id_user = ?");
    $stmt_delete_user->bind_param("i", $id_user);
    
    if ($stmt_delete_user->execute()) {
        $success_msg = 'Kurir berhasil dihapus!';
    } else {
        $error_msg = 'Gagal menghapus kurir: ' . $stmt_delete_user->error;
    }
    $stmt_delete_user->close();
}

// ============================================
// AMBIL DATA KURIR UNTUK DITAMPILKAN
// ============================================
$query_kurir = "SELECT k.*, u.nama, u.username FROM kurir k 
                JOIN users u ON k.id_user = u.id_user 
                ORDER BY u.nama ASC";
$result_kurir = $koneksi->query($query_kurir);
?>

<!-- Page Title -->
<div style="margin-bottom: 30px;">
    <h1 style="color: #1f2937; margin-bottom: 5px;">
        <i class="fas fa-user-tie"></i> Kelola Kurir
    </h1>
    <p style="color: #6b7280;">Tambah, edit, atau hapus data kurir</p>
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

<!-- Tombol Tambah Kurir -->
<div style="margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModalAdd()">
        <i class="fas fa-plus"></i> Tambah Kurir
    </button>
</div>

<!-- Tabel Data Kurir -->
<div class="card">
    <div class="card-header">
        <h2>Data Kurir</h2>
    </div>
    <div class="card-body">
        <?php if ($result_kurir->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Kendaraan</th>
                        <th>Plat Nomor</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($kurir = $result_kurir->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $kurir['nama']; ?></td>
                            <td><?php echo $kurir['username']; ?></td>
                            <td><?php echo $kurir['kendaraan']; ?></td>
                            <td><strong><?php echo $kurir['plat_nomor']; ?></strong></td>
                            <td>
                                <div class="table-actions">
                                    <button 
                                        class="btn btn-sm btn-warning" 
                                        onclick="openModalEdit(<?php echo $kurir['id_kurir']; ?>, <?php echo $kurir['id_user']; ?>, '<?php echo addslashes($kurir['nama']); ?>', '<?php echo $kurir['kendaraan']; ?>', '<?php echo $kurir['plat_nomor']; ?>')"
                                    >
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <a 
                                        href="kurir.php?delete=<?php echo $kurir['id_kurir']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus kurir ini?')"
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
                <i class="fas fa-inbox"></i> Belum ada data kurir
            </p>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Kurir -->
<div id="modalAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Kurir Baru</h2>
            <button onclick="closeModalAdd()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <form method="POST" action="kurir.php">
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="add_nama">Nama Kurir</label>
                    <input 
                        type="text" 
                        id="add_nama" 
                        name="nama" 
                        class="form-control" 
                        placeholder="Masukkan nama kurir"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="add_username">Username</label>
                    <input 
                        type="text" 
                        id="add_username" 
                        name="username" 
                        class="form-control" 
                        placeholder="Masukkan username login"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="add_password">Password</label>
                    <input 
                        type="password" 
                        id="add_password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Masukkan password"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="add_kendaraan">Jenis Kendaraan</label>
                    <input 
                        type="text" 
                        id="add_kendaraan" 
                        name="kendaraan" 
                        class="form-control" 
                        placeholder="Contoh: Motorcycle, Car, Truck"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="add_plat_nomor">Plat Nomor</label>
                    <input 
                        type="text" 
                        id="add_plat_nomor" 
                        name="plat_nomor" 
                        class="form-control" 
                        placeholder="Contoh: AB 1234 CD"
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

<!-- Modal Edit Kurir -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Kurir</h2>
            <button onclick="closeModalEdit()" style="background: none; border: none; font-size: 24px; cursor: pointer;">
                &times;
            </button>
        </div>
        <form method="POST" action="kurir.php">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id_kurir" name="id_kurir">
                <input type="hidden" id="edit_id_user" name="id_user">
                
                <div class="form-group">
                    <label for="edit_nama">Nama Kurir</label>
                    <input 
                        type="text" 
                        id="edit_nama" 
                        name="nama" 
                        class="form-control" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="edit_kendaraan">Jenis Kendaraan</label>
                    <input 
                        type="text" 
                        id="edit_kendaraan" 
                        name="kendaraan" 
                        class="form-control" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="edit_plat_nomor">Plat Nomor</label>
                    <input 
                        type="text" 
                        id="edit_plat_nomor" 
                        name="plat_nomor" 
                        class="form-control" 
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
// Fungsi modal untuk Tambah Kurir
function openModalAdd() {
    document.getElementById('modalAdd').classList.add('active');
}

function closeModalAdd() {
    document.getElementById('modalAdd').classList.remove('active');
}

// Fungsi modal untuk Edit Kurir
function openModalEdit(id_kurir, id_user, nama, kendaraan, plat_nomor) {
    document.getElementById('edit_id_kurir').value = id_kurir;
    document.getElementById('edit_id_user').value = id_user;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_kendaraan').value = kendaraan;
    document.getElementById('edit_plat_nomor').value = plat_nomor;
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
