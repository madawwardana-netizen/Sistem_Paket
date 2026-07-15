# 📚 Dokumentasi Teknis Sistem Pengantaran Paket

## Panduan Lengkap untuk Memahami Kode

### 1️⃣ SISTEM LOGIN & SESSION

#### File: `login.php`

**Proses Login:**
```php
1. User memasukkan username dan password
2. Query database untuk cari user
3. Compare password dengan hash SHA256
4. Jika cocok, set session dan redirect
5. Jika tidak, tampilkan error
```

**Kode Penting:**
```php
// Hash password dengan SHA256
hash('sha256', $password)

// Set session
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['role'] = $user['role'];

// Redirect berdasarkan role
if ($user['role'] == 'admin') {
    header("Location: admin/dashboard.php");
}
```

**Keamanan:**
- Gunakan Prepared Statement untuk prevent SQL Injection
- Password di-hash, bukan di-encrypt
- Session timeout otomatis

---

### 2️⃣ DATABASE & KONEKSI

#### File: `config/koneksi.php`

**Struktur Koneksi:**
```php
// 1. Definisikan konfigurasi
define('DB_HOST', 'localhost');
define('DB_USER', 'root');

// 2. Buat koneksi dengan MySQLi
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// 3. Check error
if ($koneksi->connect_error) {
    die("Koneksi Gagal: " . $koneksi->connect_error);
}

// 4. Set charset UTF-8
$koneksi->set_charset("utf8");
```

**Query dengan Prepared Statement:**
```php
// 1. Persiapkan query dengan placeholder ?
$stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");

// 2. Bind parameter
$stmt->bind_param("s", $username); // "s" = string

// 3. Execute
$stmt->execute();

// 4. Get result
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// 5. Close
$stmt->close();
```

**Tipe Parameter:**
```
"s" = string
"i" = integer
"d" = double
"b" = blob
```

---

### 3️⃣ CRUD OPERATIONS

#### CREATE (Tambah Data)

**Admin Tambah Paket:**
```php
// File: admin/paket.php
$stmt = $koneksi->prepare(
    "INSERT INTO paket (nama_penerima, alamat, no_hp_penerima, berat, status) 
     VALUES (?, ?, ?, ?, 'pending')"
);

$stmt->bind_param("sssd", $nama_penerima, $alamat, $no_hp_penerima, $berat);

if ($stmt->execute()) {
    $success_msg = 'Data berhasil ditambahkan!';
} else {
    $error_msg = 'Gagal: ' . $stmt->error;
}

$stmt->close();
```

#### READ (Ambil Data)

**Ambil semua paket:**
```php
$query = "SELECT * FROM paket ORDER BY created_at DESC";
$result = $koneksi->query($query);

while ($paket = $result->fetch_assoc()) {
    echo $paket['nama_penerima'];
}
```

**Ambil data dengan filter:**
```php
$stmt = $koneksi->prepare("SELECT * FROM paket WHERE id_kurir = ? AND status = ?");
$stmt->bind_param("is", $id_kurir, $status);
$stmt->execute();
$result = $stmt->get_result();
```

#### UPDATE (Ubah Data)

**Update status paket:**
```php
$stmt = $koneksi->prepare("UPDATE paket SET status = ? WHERE id_paket = ?");
$stmt->bind_param("si", $status_baru, $id_paket);

if ($stmt->execute()) {
    echo "Status diubah!";
}

$stmt->close();
```

#### DELETE (Hapus Data)

**Hapus paket:**
```php
$stmt = $koneksi->prepare("DELETE FROM paket WHERE id_paket = ?");
$stmt->bind_param("i", $id_paket);

if ($stmt->execute()) {
    echo "Data dihapus!";
}

$stmt->close();
```

---

### 4️⃣ SESSION & AUTENTIKASI

#### Proteksi Halaman

**File: `admin/header.php`**

```php
// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

// Cek apakah role adalah admin
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
```

#### Logout

```php
// Di: login.php
if (isset($_GET['logout'])) {
    session_start();
    session_destroy();
    header("Location: login.php");
    exit();
}
```

---

### 5️⃣ FILE UPLOAD & VALIDASI

#### Upload Bukti Pengiriman

**File: `kurir/update_status.php`**

```php
// 1. Cek apakah file di-upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto'])) {
    $file = $_FILES['foto'];
    
    // 2. Validasi tipe file
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_ext, $allowed_ext)) {
        $error_msg = 'Tipe file tidak diizinkan!';
    }
    
    // 3. Validasi ukuran file (5MB)
    $max_size = 5 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        $error_msg = 'File terlalu besar!';
    }
    
    // 4. Move file ke folder uploads
    $nama_file = 'bukti_' . time() . '.' . $file_ext;
    if (move_uploaded_file($file['tmp_name'], '../uploads/' . $nama_file)) {
        // 5. Save ke database
        $stmt = $koneksi->prepare("INSERT INTO bukti_pengiriman (id_paket, foto) VALUES (?, ?)");
        $stmt->bind_param("is", $id_paket, $nama_file);
        $stmt->execute();
    }
}
```

---

### 6️⃣ FORM HANDLING

#### GET vs POST

**GET - Retrieve Data:**
```php
// URL: paket.php?delete=5
if (isset($_GET['delete'])) {
    $id_paket = $_GET['delete'];
    // Delete dari database
}
```

**POST - Submit Data:**
```php
// Form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    // Insert ke database
}
```

#### Validasi Form

```php
// Validasi input kosong
if (empty($nama) || empty($alamat)) {
    $error_msg = 'Semua field harus diisi!';
} else {
    // Process...
}

// Trim whitespace
$nama = trim($_POST['nama']);

// Security: Escape string
$nama = $koneksi->real_escape_string($nama);
```

---

### 7️⃣ MODAL & JAVASCRIPT

#### Membuka Modal

```html
<!-- Tombol untuk buka modal -->
<button onclick="openModalAdd()">Tambah</button>

<!-- Modal HTML -->
<div id="modalAdd" class="modal">
    <div class="modal-content">
        <form>
            <!-- Form content -->
        </form>
    </div>
</div>
```

```javascript
// Script
function openModalAdd() {
    document.getElementById('modalAdd').classList.add('active');
}

function closeModalAdd() {
    document.getElementById('modalAdd').classList.remove('active');
}

// Close saat klik di luar modal
window.onclick = function(event) {
    let modal = document.getElementById('modalAdd');
    if (event.target == modal) {
        modal.classList.remove('active');
    }
}
```

---

### 8️⃣ QUERY KOMPLEKS

#### JOIN (Menggabung Tabel)

**Ambil data paket dengan nama kurir:**
```php
$query = "SELECT p.*, u.nama as nama_kurir 
          FROM paket p 
          LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
          LEFT JOIN users u ON k.id_user = u.id_user
          WHERE p.id_paket = ?";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_paket);
$stmt->execute();
$result = $stmt->get_result();
```

**Penjelasan:**
- `SELECT p.*` = ambil semua kolom dari paket
- `FROM paket p` = dari tabel paket dengan alias p
- `LEFT JOIN kurir k` = join dengan tabel kurir
- `ON p.id_kurir = k.id_kurir` = kondisi join
- `WHERE` = filter hasil

#### COUNT (Menghitung Data)

**Hitung total paket:**
```php
$query = "SELECT COUNT(*) AS total FROM paket WHERE status = 'terkirim'";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();
$total = $data['total']; // Hasil: integer
```

#### FILTER & KONDISI

**Filter tanggal:**
```php
$dari_tanggal = date('Y-m-d', strtotime($dari_tanggal)) . ' 00:00:00';
$sampai_tanggal = date('Y-m-d', strtotime($sampai_tanggal)) . ' 23:59:59';

$query .= " AND paket.created_at >= '$dari_tanggal'";
$query .= " AND paket.created_at <= '$sampai_tanggal'";
```

---

### 9️⃣ BEST PRACTICES

#### Security
✅ Gunakan Prepared Statement  
✅ Hash password dengan SHA256  
✅ Validate & sanitize input  
✅ Gunakan HTTPS di production  
✅ Limit file upload size  

#### Performance
✅ Gunakan INDEX pada kolom yang sering di-query  
✅ Limit jumlah row yang di-fetch  
✅ Cache query results jika perlu  
✅ Lazy load data (pagination)  

#### Code Quality
✅ Gunakan komentar yang jelas  
✅ Pisahkan logic dari presentation  
✅ Gunakan meaningful variable names  
✅ Follow consistent naming convention  

---

### 🔟 DEBUGGING

#### Tampilkan Error
```php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Tampilkan error SQL
if ($stmt->error) {
    echo "Error: " . $stmt->error;
}
```

#### Debug Query
```php
// Print query untuk debugging
echo "Query: " . $query;
echo "Result: " . json_encode($data);
```

#### Browser Console (JavaScript)
```javascript
// Buka F12 untuk lihat console
console.log("Debug info:", data);
console.error("Error message:", error);
```

---

## 📖 Penjelasan Alur Sistem

### Alur Login
```
User Submit Form
    ↓
Validasi Input
    ↓
Query Database (Prepared Statement)
    ↓
Compare Password (SHA256)
    ↓
Set Session
    ↓
Redirect ke Dashboard (berdasarkan role)
```

### Alur Admin Tambah Paket
```
Click Tombol Tambah
    ↓
Open Modal
    ↓
Submit Form
    ↓
Validasi Input
    ↓
Insert ke Database
    ↓
Refresh Halaman / Show Success Alert
```

### Alur Kurir Update Status
```
Click Tombol Update Status
    ↓
Open Modal
    ↓
Pilih Status Baru
    ↓
Submit Form
    ↓
Update Table Paket
    ↓
Insert ke Table Pengiriman (Riwayat)
    ↓
Show Success Alert
```

---

## 🎯 Kesimpulan

Sistem ini dirancang untuk pembelajaran siswa SMK dengan:
- ✅ Kode yang mudah dipahami
- ✅ Komentar dalam Bahasa Indonesia
- ✅ Struktur folder yang terorganisir
- ✅ Best practices keamanan
- ✅ Responsive design

Selamat belajar! 🚀
