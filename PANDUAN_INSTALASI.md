# 🚀 PANDUAN INSTALASI LENGKAP

## ⚡ Instalasi Cepat (5 Menit)

### Step 1: Download & Extract Project
1. Download project folder `Sistem paket` 
2. Letakkan di `D:\laragon\www\Sistem paket`

### Step 2: Setup Database
1. Buka **PhpMyAdmin** → http://localhost/phpmyadmin
2. Klik tab **SQL**
3. Copy-paste isi file `config/database.sql`
4. Klik **Go/Execute**

### Step 3: Akses Aplikasi
1. Buka browser
2. Ketik: **http://localhost/Sistem%20paket**
3. Login dengan akun demo di halaman login

---

## 📚 Instalasi Lengkap (Langkah Demi Langkah)

### TAHAP 1️⃣ - PERSIAPAN

#### Periksa Laragon Status
```
1. Buka Laragon (Desktop Application)
2. Pastikan tombol "Start All" berwarna hijau
3. MySQL dan Apache harus running
```

#### Buat Folder Project
```
Lokasi: D:\laragon\www\Sistem paket
(Jika folder sudah ada, kosongkan terlebih dahulu)
```

---

### TAHAP 2️⃣ - SETUP DATABASE

#### Metode A: Menggunakan PhpMyAdmin (Lebih Mudah)

**Langkah-langkah:**

1. **Buka PhpMyAdmin**
   - Di browser, ketik: `http://localhost/phpmyadmin`
   - Atau klik tombol "Database" di Laragon

2. **Buat Database Baru**
   - Klik tab **Databases**
   - Ketik nama: `db_paket`
   - Klik **Create**

3. **Import SQL Script**
   - Masuk ke database `db_paket`
   - Klik tab **Import**
   - Klik **Choose File**
   - Pilih file: `config/database.sql`
   - Klik **Import** (tunggu sampai selesai)

4. **Verifikasi Database**
   - Jika berhasil, akan muncul tabel-tabel:
     - users
     - kurir
     - paket
     - pengiriman
     - bukti_pengiriman

#### Metode B: Menggunakan Command Line (Advanced)

```bash
# 1. Buka Command Prompt / Terminal
# 2. Masuk ke Laragon bin folder
cd D:\laragon\bin\mysql\mysql5.7.36\bin

# 3. Login ke MySQL
mysql -u root -p

# 4. Pada prompt MySQL, jalankan:
CREATE DATABASE db_paket;
USE db_paket;
SOURCE D:/laragon/www/Sistem paket/config/database.sql;

# 5. Keluar
EXIT;
```

---

### TAHAP 3️⃣ - KONFIGURASI KONEKSI

**Edit File: `config/koneksi.php`**

```php
define('DB_HOST', 'localhost');      // ✅ Sudah benar
define('DB_USER', 'root');           // ✅ Sudah benar
define('DB_PASS', '');               // ✅ Kosong (Laragon default)
define('DB_NAME', 'db_paket');       // ✅ Sudah benar
```

**Jika menggunakan password MySQL berbeda:**

```php
define('DB_PASS', 'password_anda');  // Ganti dengan password Anda
```

---

### TAHAP 4️⃣ - SETUP FOLDER UPLOADS

**Buat Folder Uploads untuk bukti pengiriman:**

```bash
# Dengan File Manager:
1. Buka folder: D:\laragon\www\Sistem paket
2. Klik kanan → New Folder → Uploads
3. Klik kanan folder Uploads → Properties → Security
4. Berikan permission "Modify" untuk user

# Atau via Command Line:
cd D:\laragon\www\Sistem paket
mkdir uploads
```

**Verifikasi:**
- Folder `uploads` harus ada di root project
- Berikan write permission ke folder tersebut

---

### TAHAP 5️⃣ - AKSES APLIKASI

**Buka di Browser:**

```
http://localhost/Sistem%20paket
```

**Atau:**

1. Buka browser
2. Masuk ke http://localhost/
3. Klik folder "Sistem paket"

---

## 🔐 LOGIN KE APLIKASI

### Akun Demo

#### Admin
```
Username: admin
Password: admin123
```

#### Kurir 1
```
Username: kurir1
Password: kurir123
```

#### Kurir 2
```
Username: kurir2
Password: kurir123
```

---

## 🛠️ TROUBLESHOOTING

### ❌ Error 1: "Koneksi Gagal"

**Penyebab:** Database tidak terhubung

**Solusi:**
```
1. Cek apakah MySQL sudah running (Laragon - Start All)
2. Buka PhpMyAdmin dan cek apakah database `db_paket` ada
3. Pastikan file `config/koneksi.php` sudah benar
4. Buka browser console (F12) untuk lihat error detail
```

### ❌ Error 2: "404 Not Found"

**Penyebab:** Folder tidak ditemukan atau URL salah

**Solusi:**
```
1. Pastikan folder berada di: D:\laragon\www\Sistem paket
2. Gunakan URL: http://localhost/Sistem%20paket
3. Jika masih error, rename folder menjadi: sistempaket (tanpa spasi)
   Lalu akses: http://localhost/sistempaket
```

### ❌ Error 3: "File Upload Gagal"

**Penyebab:** Folder uploads tidak ada atau permission tidak benar

**Solusi:**
```
1. Buat folder: D:\laragon\www\Sistem paket\uploads
2. Klik kanan folder → Properties → Security
3. Berikan permission "Modify" untuk "Users"
4. Atau via Command: chmod 755 uploads
```

### ❌ Error 4: "Blank White Page"

**Penyebab:** PHP error atau database error

**Solusi:**
```
1. Buka browser console: F12 → Console
2. Scroll terminal Laragon untuk lihat error message
3. Cek error log: D:\laragon\logs\php_error.log
4. Pastikan semua file sudah terupload dengan benar
```

### ❌ Error 5: "Table not found"

**Penyebab:** Database belum di-import dengan benar

**Solusi:**
```
1. Buka PhpMyAdmin
2. Pergi ke database: db_paket
3. Cek apakah semua tabel ada (users, kurir, paket, dll)
4. Jika tidak ada, import ulang file: config/database.sql
5. Jika perlu reset, hapus database dan buat baru
```

---

## ✅ CHECKLIST INSTALASI

```
☑ Laragon sudah running (Apache + MySQL)
☑ Folder "Sistem paket" sudah di D:\laragon\www\
☑ Database "db_paket" sudah dibuat
☑ File SQL sudah di-import (tabel sudah ada)
☑ File config/koneksi.php sudah benar
☑ Folder uploads sudah dibuat
☑ Dapat mengakses http://localhost/Sistem%20paket
☑ Dapat login dengan akun admin/admin123
```

---

## 🎯 NAVIGASI AWAL

### Untuk Admin:
```
1. Login dengan: admin / admin123
2. Akan masuk ke: admin/dashboard.php
3. Dashboard menampilkan statistik paket
4. Di sidebar, ada menu:
   - Kelola Paket (CRUD)
   - Kelola Kurir (CRUD)
   - Assign Paket (tugaskan paket ke kurir)
   - Monitoring (lihat status real-time)
   - Laporan (export laporan)
```

### Untuk Kurir:
```
1. Login dengan: kurir1 / kurir123
2. Akan masuk ke: kurir/dashboard.php
3. Dashboard menampilkan statistik paket kurir
4. Di sidebar, ada menu:
   - Paket Saya (list paket yang ditugaskan)
   - Update Status (ubah status pengiriman)
   - Riwayat Pengiriman (history)
```

---

## 📂 STRUKTUR FOLDER FINAL

```
Sistem paket/
├── config/
│   ├── koneksi.php              ✅
│   └── database.sql             ✅
├── assets/
│   ├── css/
│   │   └── style.css            ✅
│   ├── js/
│   │   └── main.js              ✅
│   └── images/
├── admin/
│   ├── header.php               ✅
│   ├── footer.php               ✅
│   ├── dashboard.php            ✅
│   ├── paket.php                ✅
│   ├── kurir.php                ✅
│   ├── assign_paket.php         ✅
│   ├── monitoring.php           ✅
│   └── laporan.php              ✅
├── kurir/
│   ├── header.php               ✅
│   ├── footer.php               ✅
│   ├── dashboard.php            ✅
│   ├── paket_saya.php           ✅
│   ├── update_status.php        ✅
│   └── riwayat.php              ✅
├── uploads/                     📁 (Harus dibuat manual)
├── login.php                    ✅
├── index.php                    ✅
├── README.md                    ✅
├── DOKUMENTASI_TEKNIS.md        ✅
├── PANDUAN_INSTALASI.md         ✅ (File ini)
└── .gitignore                   ✅
```

---

## 🎓 NEXT STEPS

### Setelah Instalasi:
1. ✅ Eksplorasi dashboard admin dan kurir
2. ✅ Coba tambah data paket dan kurir
3. ✅ Assign paket ke kurir
4. ✅ Login sebagai kurir dan update status
5. ✅ Upload bukti pengiriman
6. ✅ Lihat laporan dan monitoring

### Untuk Development:
1. Baca file `DOKUMENTASI_TEKNIS.md` untuk memahami kode
2. Edit file untuk tambah fitur baru
3. Test di berbagai browser
4. Cek mobile responsiveness di smartphone

### Best Practices:
1. Selalu backup database sebelum testing
2. Gunakan komentar dalam kode
3. Test CRUD operations di semua halaman
4. Cek error console sebelum commit

---

## 📞 TIPS & TRICKS

### Quick MySQL Commands
```bash
# Buat database baru
CREATE DATABASE db_paket;

# Lihat semua database
SHOW DATABASES;

# Hapus database
DROP DATABASE db_paket;

# Backup database
mysqldump -u root db_paket > backup.sql

# Restore database
mysql -u root db_paket < backup.sql
```

### Common PHP Errors
```php
// Error: undefined index
$value = $_POST['nama'] ?? 'default'; // Use null coalescing

// Error: header already sent
// Pastikan tidak ada output sebelum header()

// Error: undefined variable
if (isset($variable)) { }  // Always check first

// Error: SQL syntax
// Gunakan echo $query; untuk debug
```

### Browser Console Tips
```javascript
// Buka dengan: F12 atau Ctrl+Shift+I
// Lihat errors di tab "Console"
// Lihat network requests di tab "Network"
// Inspect element di tab "Elements"
```

---

## ✨ SELAMAT!

Anda sudah berhasil menginstall **Sistem Pengantaran Paket**!

🎉 Silakan eksplorasi aplikasi dan pelajari kodenya.

📚 Untuk pertanyaan teknis, baca file `DOKUMENTASI_TEKNIS.md`

---

**Dibuat dengan ❤️ untuk Pembelajaran SMK**
