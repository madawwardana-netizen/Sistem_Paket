# 📦 Sistem Pengantaran Paket

Aplikasi web untuk mengelola sistem pengantaran paket dengan role **Admin** dan **Kurir**.

## 🎯 Fitur Utama

### Admin
- 📊 **Dashboard** - Statistik paket, kurir, dan progress
- 📦 **Kelola Paket** - Tambah, edit, hapus data paket
- 👥 **Kelola Kurir** - Tambah, edit, hapus data kurir
- 🔗 **Assign Paket** - Tugaskan paket ke kurir
- 👁️ **Monitoring** - Monitor status pengiriman real-time
- 📄 **Laporan** - Filter tanggal dan export laporan

### Kurir
- 📊 **Dashboard** - Statistik paket, progress pengiriman
- 📦 **Paket Saya** - Lihat daftar paket yang ditugaskan
- ✏️ **Update Status** - Ubah status paket (Pending → Diantar → Terkirim/Gagal)
- 📸 **Upload Bukti** - Upload foto bukti pengiriman
- 📜 **Riwayat** - Lihat riwayat pengiriman sebelumnya

## 🛠️ Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP Native
- **Database**: MySQL
- **UI Framework**: Bootstrap 5 (Custom CSS Orange Theme)
- **Icons**: FontAwesome 6

## 📋 Persyaratan Sistem

- PHP 7.4+
- MySQL 5.7+
- Web Server (Apache/Nginx)
- Browser Modern (Chrome, Firefox, Safari, Edge)

## 🚀 Instalasi

### 1. Setup Database

1. Buka **PhpMyAdmin** (http://localhost/phpmyadmin)
2. Buat database baru bernama `db_paket`
3. Import file `config/database.sql`:
   - Klik tab **Import**
   - Pilih file `config/database.sql`
   - Klik **Import**

### 2. Konfigurasi Database

Edit file `config/koneksi.php` dan sesuaikan konfigurasi:

```php
define('DB_HOST', 'localhost');    // Host database
define('DB_USER', 'root');         // Username database
define('DB_PASS', '');             // Password database
define('DB_NAME', 'db_paket');     // Nama database
```

### 3. Setup Folder

Pastikan folder `uploads/` sudah ada dan memiliki permission untuk write:

```bash
mkdir uploads
chmod 755 uploads
```

### 4. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/Sistem paket
```

## 🔐 Login Credentials

### Admin
- **Username**: `admin`
- **Password**: `admin123`

### Kurir 1
- **Username**: `kurir1`
- **Password**: `kurir123`

### Kurir 2
- **Username**: `kurir2`
- **Password**: `kurir123`

## 📁 Struktur Folder

```
Sistem paket/
├── config/
│   ├── koneksi.php              # Konfigurasi database
│   └── database.sql             # Script database
├── assets/
│   ├── css/
│   │   └── style.css            # Styling utama
│   ├── js/
│   │   └── main.js              # JavaScript helper
│   └── images/                  # Folder untuk image
├── admin/
│   ├── header.php               # Header admin
│   ├── footer.php               # Footer admin
│   ├── dashboard.php            # Dashboard admin
│   ├── paket.php                # CRUD paket
│   ├── kurir.php                # CRUD kurir
│   ├── assign_paket.php         # Assign paket ke kurir
│   ├── monitoring.php           # Monitoring pengiriman
│   └── laporan.php              # Laporan pengiriman
├── kurir/
│   ├── header.php               # Header kurir
│   ├── footer.php               # Footer kurir
│   ├── dashboard.php            # Dashboard kurir
│   ├── paket_saya.php           # List paket kurir
│   ├── update_status.php        # Update status & upload bukti
│   └── riwayat.php              # Riwayat pengiriman
├── uploads/                     # Folder upload bukti pengiriman
├── login.php                    # Halaman login
├── index.php                    # Index/home page
└── README.md                    # File dokumentasi
```

## 📊 Database Schema

### Tabel `users`
```sql
id_user (PK)
nama
username (UNIQUE)
password (SHA256)
role (admin/kurir)
```

### Tabel `kurir`
```sql
id_kurir (PK)
id_user (FK)
kendaraan
plat_nomor (UNIQUE)
```

### Tabel `paket`
```sql
id_paket (PK)
nama_penerima
alamat
no_hp_penerima
berat
status (pending/diantar/terkirim/gagal)
id_kurir (FK)
created_at
```

### Tabel `pengiriman`
```sql
id_pengiriman (PK)
id_paket (FK)
status
keterangan
tanggal
```

### Tabel `bukti_pengiriman`
```sql
id_bukti (PK)
id_paket (FK)
foto
uploaded_at
```

## 🎨 Desain

### Warna Utama
- **Primary (Orange)**: `#f97316`
- **Primary Dark**: `#ea580c`
- **Primary Light**: `#fed7aa`

### Komponen UI
- ✅ Card-based dashboard
- ✅ Sidebar navigation
- ✅ Modal popup
- ✅ Badge status
- ✅ Responsive design
- ✅ Smooth transitions
- ✅ Loading spinner

## 💡 Tips Penggunaan

### Untuk Admin:
1. Mulai dengan menambah data kurir
2. Tambahkan data paket
3. Assign paket ke kurir
4. Monitor progress pengiriman
5. Buat laporan sesuai kebutuhan

### Untuk Kurir:
1. Cek dashboard untuk melihat statistik
2. Lihat "Paket Saya" untuk paket yang ditugaskan
3. Update status sesuai progres pengiriman
4. Upload bukti foto saat paket terkirim
5. Lihat riwayat pengiriman di halaman "Riwayat"

## 🔒 Keamanan

- ✅ Password di-hash menggunakan SHA256
- ✅ Prepared Statement untuk SQL Injection Prevention
- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ File upload validation

## 🐛 Troubleshooting

### Error: "Koneksi Gagal"
- Pastikan MySQL sudah berjalan
- Cek username dan password di `config/koneksi.php`
- Pastikan database `db_paket` sudah dibuat

### Error: "Folder uploads tidak ditemukan"
- Buat folder `uploads` di root project
- Berikan permission 755 untuk folder tersebut

### File upload gagal
- Cek ukuran file (maksimal 5MB)
- Pastikan file adalah image (JPG, PNG, GIF)
- Cek permission folder `uploads`

## 📝 Catatan Penting

- Semua kode sudah dikomentar dalam Bahasa Indonesia
- Cocok untuk pembelajaran Siswa SMK
- Menggunakan PHP Native (tidak pakai framework)
- Database MySQLi dengan Prepared Statement

## 🎓 Pembelajaran

File ini ideal untuk belajar:
- PHP Native
- MySQL & Prepared Statement
- Session & Authentication
- CRUD Operations
- Form Handling & File Upload
- Responsive Web Design
- JavaScript & DOM Manipulation

## 📞 Support

Untuk pertanyaan atau error, silakan:
1. Cek folder `config/database.sql` untuk reset database
2. Pastikan semua file sudah terupload dengan benar
3. Cek error di browser console (F12)

---

**Dibuat untuk Pembelajaran SMK Negeri Bandung**
**Tahun 2024**
