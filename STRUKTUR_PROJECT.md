# 📋 RINGKASAN FILE & STRUKTUR PROJECT

## 🎯 Project Overview

**Sistem Pengantaran Paket** adalah aplikasi web lengkap untuk mengelola pengiriman paket dengan dua role: **Admin** dan **Kurir**.

**Stack Teknologi:**
- Frontend: HTML5, CSS3 (Custom + Bootstrap), JavaScript
- Backend: PHP Native 7.4+
- Database: MySQL 5.7+
- Desain: Orange Primary Color Theme, Responsive Mobile-Friendly

---

## 📂 FILE STRUCTURE & PENJELASAN

### 🔹 ROOT FOLDER

```
Sistem paket/
```

| File | Tujuan |
|------|--------|
| **index.php** | Redirect ke login atau dashboard sesuai role |
| **login.php** | Halaman login dengan session management |
| **README.md** | Dokumentasi umum project |
| **PANDUAN_INSTALASI.md** | Step-by-step installation guide |
| **DOKUMENTASI_TEKNIS.md** | Technical documentation & code samples |
| **.gitignore** | Git ignore configuration |

---

### 🔹 FOLDER: `/config`

```
config/
├── koneksi.php        # Database connection & configuration
└── database.sql       # SQL script untuk membuat database & tabel
```

**Penjelasan:**

- **koneksi.php**
  - Konfigurasi database (host, user, password, dbname)
  - Membuat koneksi MySQLi
  - Set charset UTF-8
  - Session timeout
  - **Fungsi Utama:** Database connection gateway

- **database.sql**
  - Script untuk membuat database `db_paket`
  - Membuat 5 tabel (users, kurir, paket, pengiriman, bukti_pengiriman)
  - Insert data awal (2 admin, 2 kurir, 2 paket demo)
  - Create indexes untuk optimasi query
  - **Fungsi Utama:** Database initialization

---

### 🔹 FOLDER: `/assets`

```
assets/
├── css/
│   └── style.css       # Stylesheet utama (orange theme)
├── js/
│   └── main.js         # JavaScript helper functions
└── images/             # Folder untuk image files
```

**Penjelasan:**

- **style.css** (500+ lines)
  - CSS variables (colors, shadows)
  - Global reset & typography
  - Layout components (header, sidebar, cards)
  - Form styling
  - Table styling
  - Modal popup styling
  - Badge & button styling
  - Responsive design (mobile-first)
  - Animation & transition effects
  - **Fungsi Utama:** Complete UI/UX styling

- **main.js** (200+ lines)
  - Utility functions (format tanggal, currency, file size)
  - Form validation
  - Modal handling
  - Alert & notification
  - Local storage helper
  - **Fungsi Utama:** JavaScript helper functions

---

### 🔹 FOLDER: `/admin`

```
admin/
├── header.php          # Navigation bar & sidebar untuk admin
├── footer.php          # Footer page
├── dashboard.php       # Dashboard dengan statistik
├── paket.php          # CRUD Paket (Tambah, Edit, Hapus)
├── kurir.php          # CRUD Kurir (Tambah, Edit, Hapus)
├── assign_paket.php   # Assign paket ke kurir
├── monitoring.php     # Monitor status pengiriman real-time
└── laporan.php        # Laporan pengiriman dengan filter tanggal
```

**Penjelasan Detail:**

1. **header.php**
   - Check auth (user sudah login?)
   - Check role (harus admin)
   - Navbar dengan branding
   - Sidebar menu
   - Session info
   - **Fungsi:** Proteksi halaman & navigation

2. **dashboard.php**
   - Hitung total paket, pending, diantar, terkirim, gagal
   - Hitung total kurir
   - Display stat boxes
   - Display progress bars
   - Quick menu links
   - **Fungsi:** Admin overview dashboard

3. **paket.php** (CRUD)
   - **CREATE:** Modal form tambah paket
   - **READ:** Tabel list semua paket
   - **UPDATE:** Modal edit paket
   - **DELETE:** Confirm delete paket
   - Data validation & error handling
   - **Fungsi:** Manage semua paket

4. **kurir.php** (CRUD)
   - **CREATE:** Tambah kurir + create user account
   - **READ:** Tabel list semua kurir
   - **UPDATE:** Edit data kurir
   - **DELETE:** Delete kurir + user account
   - Password hashing (SHA256)
   - **Fungsi:** Manage semua kurir

5. **assign_paket.php**
   - Tampil paket yang belum di-assign
   - Dropdown select kurir
   - Button assign
   - Tampil paket yang sudah di-assign
   - Insert ke tabel pengiriman
   - **Fungsi:** Tugaskan paket ke kurir

6. **monitoring.php**
   - Filter status (pending, diantar, terkirim, gagal)
   - Table semua paket + status real-time
   - Detail modal untuk setiap paket
   - Menampilkan info kurir + kendaraan
   - **Fungsi:** Monitor pengiriman real-time

7. **laporan.php**
   - Filter tanggal (dari - sampai)
   - Filter status
   - Display statistik
   - Table laporan pengiriman
   - Print functionality (CSS media print)
   - **Fungsi:** Generate laporan pengiriman

8. **footer.php**
   - Closing tags HTML
   - Include JS files
   - **Fungsi:** Page footer

---

### 🔹 FOLDER: `/kurir`

```
kurir/
├── header.php          # Navigation bar & sidebar untuk kurir
├── footer.php          # Footer page
├── dashboard.php       # Dashboard dengan statistik
├── paket_saya.php     # List paket yang ditugaskan ke kurir
├── update_status.php  # Update status & upload bukti
└── riwayat.php        # Riwayat pengiriman sebelumnya
```

**Penjelasan Detail:**

1. **header.php**
   - Check auth (user sudah login?)
   - Check role (harus kurir)
   - Navbar dengan branding
   - Sidebar menu (berbeda dari admin)
   - Session info
   - **Fungsi:** Proteksi halaman kurir & navigation

2. **dashboard.php**
   - Hitung total, pending, diantar, terkirim, gagal HANYA untuk kurir ini
   - Query: `WHERE id_kurir = ?` (prepared statement)
   - Display stat boxes
   - Display progress bars
   - Quick menu links
   - **Fungsi:** Kurir overview dashboard

3. **paket_saya.php**
   - Ambil id_kurir dari session user
   - Query paket yang di-assign ke kurir ini
   - Display dalam tabel
   - Detail modal
   - **Fungsi:** List paket kurir

4. **update_status.php**
   - Modal untuk update status (3 pilihan: diantar, terkirim, gagal)
   - Insert ke tabel pengiriman (riwayat)
   - Modal untuk upload bukti (foto)
   - File validation (tipe, ukuran)
   - Move uploaded file ke folder uploads
   - Save ke tabel bukti_pengiriman
   - **Fungsi:** Update status + upload bukti

5. **riwayat.php**
   - Query paket + pengiriman history
   - Display dengan tabel lengkap
   - Detail modal dengan keterangan
   - Hitung total paket selesai
   - **Fungsi:** View riwayat pengiriman

6. **footer.php**
   - Closing tags HTML
   - Include JS files
   - **Fungsi:** Page footer

---

### 🔹 FOLDER: `/uploads`

```
uploads/
├── bukti_1_1234567890.jpg
├── bukti_2_1234567891.png
└── ... (lebih banyak bukti pengiriman)
```

**Penjelasan:**
- Folder untuk menyimpan upload bukti pengiriman (foto)
- Naming convention: `bukti_[id_paket]_[timestamp].[ext]`
- Validasi: JPG, PNG, GIF, Max 5MB
- **Fungsi:** Store bukti pengiriman

---

## 🗄️ DATABASE SCHEMA

### Tabel: `users`
```sql
id_user (PK)          INT AUTO_INCREMENT
nama                  VARCHAR(100)
username              VARCHAR(50) UNIQUE
password              VARCHAR(255) [SHA256]
role                  ENUM('admin', 'kurir')
created_at            TIMESTAMP
```

### Tabel: `kurir`
```sql
id_kurir (PK)         INT AUTO_INCREMENT
id_user (FK)          INT
kendaraan             VARCHAR(50)
plat_nomor            VARCHAR(20) UNIQUE
```

### Tabel: `paket`
```sql
id_paket (PK)         INT AUTO_INCREMENT
nama_penerima         VARCHAR(100)
alamat                TEXT
no_hp_penerima        VARCHAR(15)
berat                 DECIMAL(5,2)
status                ENUM('pending', 'diantar', 'terkirim', 'gagal')
id_kurir (FK)         INT (NULL)
created_at            TIMESTAMP
```

### Tabel: `pengiriman`
```sql
id_pengiriman (PK)    INT AUTO_INCREMENT
id_paket (FK)         INT
status                ENUM('pending', 'diantar', 'terkirim', 'gagal')
keterangan            TEXT
tanggal               TIMESTAMP
```

### Tabel: `bukti_pengiriman`
```sql
id_bukti (PK)         INT AUTO_INCREMENT
id_paket (FK)         INT
foto                  VARCHAR(255)
uploaded_at           TIMESTAMP
```

---

## 🔐 AUTHENTICATION & SECURITY

### Password Hashing
```php
// Menggunakan SHA256 (dalam production, gunakan bcrypt)
hash('sha256', $password)

// Default demo accounts:
// admin: admin123 (hashed)
// kurir1: kurir123 (hashed)
```

### Prepared Statement (SQL Injection Prevention)
```php
$stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
```

### Session Management
```php
session_start();
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['role'] = $user['role'];
$_SESSION['nama'] = $user['nama'];
```

### Role-Based Access Control
```php
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
```

---

## 🎨 DESAIN & UI/UX

### Color Scheme
```css
Primary (Orange):    #f97316
Primary Dark:        #ea580c
Primary Light:       #fed7aa
Secondary:           #1f2937
Success:             #22c55e
Danger:              #ef4444
Warning:             #f59e0b
Info:                #3b82f6
```

### Components
- ✅ Cards with shadow & hover effect
- ✅ Badge (status indicator)
- ✅ Modal popup (smooth fade-in)
- ✅ Progress bars
- ✅ Tables (striped, hover)
- ✅ Buttons (primary, secondary, danger, warning)
- ✅ Forms (validation feedback)
- ✅ Sidebar navigation (responsive)
- ✅ Stat boxes (colorful indicators)

---

## 🔧 FITUR TEKNIS

### Form Validation
```php
// Server-side
if (empty($nama)) {
    $error_msg = 'Nama tidak boleh kosong!';
}

// Prepared statement
$stmt->bind_param("s", trim($nama));
```

### File Upload
```php
// Validate file type & size
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
$max_size = 5 * 1024 * 1024; // 5MB

// Generate unique filename
$nama_file = 'bukti_' . $id_paket . '_' . time() . '.' . $ext;

// Move to uploads folder
move_uploaded_file($file['tmp_name'], '../uploads/' . $nama_file);
```

### Modal & JavaScript
```javascript
// Open modal
function openModalAdd() {
    document.getElementById('modalAdd').classList.add('active');
}

// Close modal
function closeModalAdd() {
    document.getElementById('modalAdd').classList.remove('active');
}

// Click outside to close
window.onclick = function(event) {
    if (event.target == modal) {
        modal.classList.remove('active');
    }
}
```

---

## 📊 REPORTING & ANALYTICS

### Admin Reports
- Filter by date range
- Filter by status
- Total count per status
- Progress percentage
- Print functionality

### Kurir Statistics
- Total paket assigned
- Total delivered
- Total failed
- Progress tracking

---

## 📝 COMMENTS & DOCUMENTATION

Semua file sudah dilengkapi dengan:
- ✅ Komentar header (file purpose)
- ✅ Section comments (fitur breakdown)
- ✅ Inline comments (penjelasan logika)
- ✅ Bahasa Indonesia (memudahkan siswa SMK)

---

## 🎯 KEY TAKEAWAYS

### Untuk Admin
1. Kelola semua paket dan kurir
2. Assign paket ke kurir
3. Monitor pengiriman real-time
4. Generate laporan

### Untuk Kurir
1. Lihat paket yang ditugaskan
2. Update status pengiriman
3. Upload bukti pengiriman
4. Lihat riwayat pengiriman

### Keamanan
- ✅ Login dengan hashed password
- ✅ Prepared statement untuk query
- ✅ File upload validation
- ✅ Role-based access control

### Best Practices
- ✅ Clean code structure
- ✅ Modular design (reusable components)
- ✅ Error handling
- ✅ Responsive design
- ✅ Security first approach

---

## 🚀 DEPLOYMENT CHECKLIST

```
☑ Database sudah setup dengan script
☑ Folder uploads sudah dibuat
☑ File koneksi sudah dikonfigurasi
☑ Semua file PHP sudah terupload
☑ CSS & JS sudah terupload
☑ Login berfungsi dengan akun demo
☑ CRUD paket berfungsi
☑ CRUD kurir berfungsi
☑ Assign paket berfungsi
☑ Update status & upload bukti berfungsi
☑ Dashboard & laporan berfungsi
☑ Responsive design sudah tested
```

---

**Total Files Created: 30+**
**Total Lines of Code: 5000+**
**Documentation Files: 3**

🎉 **Project siap digunakan untuk pembelajaran SMK!**
