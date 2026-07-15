/**
 * ============================================
 * JAVASCRIPT UTAMA - main.js
 * Fungsi-fungsi helper untuk aplikasi
 * ============================================
 */

// Fungsi untuk format tanggal
function formatTanggal(date) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(date).toLocaleDateString('id-ID', options);
}

// Fungsi untuk format jam
function formatJam(date) {
    const jam = new Date(date).toLocaleTimeString('id-ID', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
    return jam;
}

// Fungsi untuk validasi email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Fungsi untuk validasi nomor telepon
function validatePhoneNumber(phone) {
    const re = /^(\+62|0)[0-9]{9,12}$/;
    return re.test(phone);
}

// Fungsi untuk format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

// Fungsi untuk format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Fungsi untuk show toast/alert
function showAlert(message, type = 'info') {
    // type: 'success', 'error', 'info', 'warning'
    console.log(`[${type.toUpperCase()}] ${message}`);
}

// Fungsi untuk konfirmasi aksi
function confirmAction(message) {
    return confirm(message);
}

// Fungsi untuk blur effect pada halaman
function blurPage() {
    const mainContent = document.querySelector('main');
    if (mainContent) {
        mainContent.style.filter = 'blur(5px)';
    }
}

// Fungsi untuk remove blur effect pada halaman
function unblurPage() {
    const mainContent = document.querySelector('main');
    if (mainContent) {
        mainContent.style.filter = 'none';
    }
}

// Fungsi untuk loading effect
function showLoadingSpinner() {
    const spinner = document.createElement('div');
    spinner.id = 'loadingSpinner';
    spinner.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        z-index: 9999;
        text-align: center;
    `;
    spinner.innerHTML = `
        <div style="
            width: 40px;
            height: 40px;
            border: 4px solid #f0f0f0;
            border-top: 4px solid #f97316;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        "></div>
        <p style="margin-top: 15px; color: #666;">Loading...</p>
        <style>
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
    `;
    document.body.appendChild(spinner);
}

// Fungsi untuk remove loading spinner
function hideLoadingSpinner() {
    const spinner = document.getElementById('loadingSpinner');
    if (spinner) {
        spinner.remove();
    }
}

// Fungsi untuk validasi form
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('input, textarea, select');
    let isValid = true;
    
    inputs.forEach(input => {
        if (input.hasAttribute('required') && !input.value.trim()) {
            input.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            input.style.borderColor = '';
        }
    });
    
    return isValid;
}

// Event listener untuk validasi saat input
document.addEventListener('input', function(e) {
    if (e.target.hasAttribute('required')) {
        if (e.target.value.trim()) {
            e.target.style.borderColor = '';
        }
    }
});

// Function untuk auto-hide alert setelah beberapa detik
function autoHideAlert() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s ease';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
}

// Jalankan auto-hide alert saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    autoHideAlert();
});

// Responsive navigation toggle
document.addEventListener('DOMContentLoaded', function() {
    const navbarMenu = document.querySelector('.navbar-menu');
    if (navbarMenu) {
        // Hide menu on mobile devices
        if (window.innerWidth <= 768) {
            navbarMenu.style.display = 'none';
        }
    }
});

// Window resize event
window.addEventListener('resize', function() {
    const navbarMenu = document.querySelector('.navbar-menu');
    if (navbarMenu) {
        if (window.innerWidth <= 768) {
            navbarMenu.style.display = 'none';
        } else {
            navbarMenu.style.display = 'flex';
        }
    }
});
