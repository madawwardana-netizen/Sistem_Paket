<?php
// ============================================
// HALAMAN LOGIN - LOGIN.PHP
// Digunakan untuk autentikasi user
// ============================================

// Mulai session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hapus session jika ada (untuk logout)
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Jika user sudah login, redirect ke dashboard
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: kurir/dashboard.php");
    }
    exit();
}

// Include file konfigurasi database
require_once 'config/koneksi.php';

$error = ''; // Variable untuk menyimpan pesan error

// Jika form di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil nilai dari form
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Validasi input
    if (empty($username) || empty($password)) {
        $error = 'Username dan password tidak boleh kosong!';
    } else {
        // Query untuk mencari user berdasarkan username
        // Gunakan prepared statement untuk keamanan (SQL Injection Prevention)
        $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // User ditemukan
            $user = $result->fetch_assoc();
            
            // Verify password dengan hash SHA2
            // Password di-hash menggunakan SHA2(password, 256)
            if (hash('sha256', $password) === $user['password']) {
                // Password cocok, simpan session
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect berdasarkan role
                if ($user['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: kurir/dashboard.php");
                }
                exit();
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Username tidak ditemukan!';
        }
        
        // Tutup prepared statement
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengantaran Paket</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Container Login -->
    <div class="login-container">
        <div class="login-box">
            <!-- Logo dan Judul -->
            <div style="text-align: center; margin-bottom: 30px;">
                <i class="fas fa-box" style="font-size: 48px; color: #f97316;"></i>
            </div>
            
            <h1>Sistem Paket</h1>
            <p class="subtitle">Aplikasi Pengantaran Paket</p>
            
            <!-- Tampilkan pesan error jika ada -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <!-- Form Login -->
            <form method="POST" action="login.php">
                <!-- Input Username -->
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-control" 
                        placeholder="Masukkan username"
                        autofocus
                        required
                    >
                </div>
                
                <!-- Input Password -->
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Masukkan password"
                        required
                    >
                </div>
                
                <!-- Tombol Login -->
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <!-- Informasi Login Demo -->
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                <p style="font-size: 12px; color: #6b7280; margin-bottom: 10px;"><strong>Demo Login:</strong></p>
                <p style="font-size: 12px; color: #6b7280; margin: 5px 0;">
                    <strong>Admin:</strong> admin / admin123
                </p>
                <p style="font-size: 12px; color: #6b7280; margin: 5px 0;">
                    <strong>Kurir:</strong> kurir1 / kurir123
                </p>
            </div>
        </div>
    </div>
</body>
</html>
