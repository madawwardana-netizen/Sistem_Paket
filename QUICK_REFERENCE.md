# 🔧 QUICK REFERENCE & TIPS

## ⚡ Quick Commands

### Start Laragon
```bash
# Windows
# Buka aplikasi Laragon → Klik "Start All"

# Atau via Terminal
cd D:\laragon
laragon.exe
```

### MySQL Commands
```bash
# Access MySQL dari terminal
mysql -u root -p

# List databases
SHOW DATABASES;

# Select database
USE db_paket;

# List tables
SHOW TABLES;

# Show table structure
DESCRIBE paket;

# Show data
SELECT * FROM paket;

# Count rows
SELECT COUNT(*) FROM paket;

# Backup database
mysqldump -u root db_paket > backup_db_paket.sql

# Restore database
mysql -u root db_paket < backup_db_paket.sql

# Reset database (dangerous!)
DROP DATABASE db_paket;
```

---

## 🛠️ DEVELOPMENT TIPS

### Edit PHP Files
```bash
# Use any text editor
# Recommended: VS Code, Sublime Text

# Best practices:
# 1. Always include comments
# 2. Use consistent indentation (4 spaces)
# 3. Follow variable naming (snake_case untuk PHP)
# 4. Test immediately after edit
```

### Add New Feature
```
1. Plan the feature (database changes?)
2. Update database schema if needed
3. Create PHP file / update existing
4. Add CSS styling if needed
5. Add JavaScript if needed
6. Test thoroughly
7. Add comments
```

### Testing
```bash
# Browser testing
1. Open http://localhost/Sistem%20paket
2. Test login (admin & kurir)
3. Test CRUD operations
4. Test file upload
5. Check browser console (F12)

# Database testing
1. Open PhpMyAdmin
2. Check tabel struktur
3. View data inserted/updated
4. Verify relationships (FK)

# Mobile testing
1. Use Chrome DevTools (F12 → Toggle device toolbar)
2. Or use physical smartphone on same network
```

---

## 📊 Common Queries Cheat Sheet

### SELECT dengan JOIN
```sql
-- Ambil paket dengan nama kurir
SELECT p.*, u.nama as nama_kurir
FROM paket p 
LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
LEFT JOIN users u ON k.id_user = u.id_user;

-- Ambil pengiriman selesai dengan detail paket
SELECT p.*, pg.status, pg.tanggal
FROM paket p
JOIN pengiriman pg ON p.id_paket = pg.id_paket
WHERE pg.status = 'terkirim';
```

### COUNT & GROUP
```sql
-- Hitung paket per status
SELECT status, COUNT(*) as total 
FROM paket 
GROUP BY status;

-- Hitung paket per kurir
SELECT u.nama, COUNT(p.id_paket) as total_paket
FROM paket p
JOIN kurir k ON p.id_kurir = k.id_kurir
JOIN users u ON k.id_user = u.id_user
GROUP BY k.id_kurir;
```

### DATE FILTER
```sql
-- Paket hari ini
SELECT * FROM paket 
WHERE DATE(created_at) = CURDATE();

-- Paket bulan ini
SELECT * FROM paket 
WHERE MONTH(created_at) = MONTH(CURDATE())
AND YEAR(created_at) = YEAR(CURDATE());

-- Paket antara tanggal
SELECT * FROM paket
WHERE created_at >= '2024-01-01' 
AND created_at <= '2024-12-31';
```

### UPDATE & DELETE
```sql
-- Update status paket
UPDATE paket SET status = 'terkirim' WHERE id_paket = 1;

-- Update multiple columns
UPDATE paket 
SET status = 'diantar', id_kurir = 2 
WHERE id_paket = 3;

-- Delete with condition
DELETE FROM paket WHERE status = 'gagal' AND id_kurir IS NULL;
```

---

## 🐛 COMMON ERRORS & FIXES

### PHP Errors

```
Error: "Undefined variable"
Fix: Check if isset($var) before using
    if (isset($_POST['nama'])) { }

Error: "Call to undefined function"
Fix: Check function is defined
    Use require_once or include_once

Error: "Headers already sent"
Fix: Make sure header() is before any output
    No whitespace/echo before header()

Error: "Unexpected T_VARIABLE"
Fix: Check syntax - missing semicolon or bracket
    Use IDE with syntax highlighting
```

### Database Errors

```
Error: "Access denied for user 'root'"
Fix: Check username/password in config/koneksi.php
    Verify MySQL is running

Error: "Table not found"
Fix: Make sure database.sql was imported correctly
    Check PhpMyAdmin if tables exist

Error: "Duplicate entry for unique key"
Fix: Check UNIQUE constraints (username, plat_nomor)
    Don't insert duplicate values

Error: "Referential integrity constraint failed"
Fix: Make sure Foreign Key references exist
    Delete parent record before child
```

### JavaScript Errors

```
Error: "$ is not defined"
Fix: Include jQuery (if using)
    Or use vanilla JavaScript

Error: "Cannot read property 'classList' of null"
Fix: Element ID doesn't exist
    Check HTML for typo in id

Error: "Form submission failed"
Fix: Check form method & action
    Check browser console for details
```

---

## 🔍 DEBUGGING TECHNIQUES

### PHP Debugging
```php
// 1. Echo debug (don't use in production)
echo "Debug: " . print_r($data, true);

// 2. Check if variable exists
if (isset($variable)) {
    echo "Variable exists";
}

// 3. Check SQL query
echo "Query: " . $query;

// 4. Check database error
if ($stmt->error) {
    echo "DB Error: " . $stmt->error;
}

// 5. Enable all errors
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### JavaScript Debugging
```javascript
// 1. Console log
console.log("Debug:", variable);
console.error("Error:", error);

// 2. Check element exists
console.log(document.getElementById('myId'));

// 3. Check event listener
element.addEventListener('click', function() {
    console.log('Clicked!');
});

// 4. Breakpoint (F12 → Sources → Click line)
// Code will pause at that line

// 5. Network tab (F12 → Network)
// Check all API calls & responses
```

### Browser Console (F12)
```
Tab 1: Elements - Inspect HTML structure
Tab 2: Console - See logs & errors
Tab 3: Sources - Debug JavaScript
Tab 4: Network - Monitor requests
Tab 5: Application - Check cookies & storage
```

---

## 🚀 PERFORMANCE TIPS

### PHP Optimization
```php
// 1. Use prepared statement (prevent SQL injection + fast)
// GOOD:
$stmt = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

// BAD:
$query = "SELECT * FROM users WHERE id = " . $id;

// 2. Close database connections
$stmt->close();
$koneksi->close();

// 3. Limit query results
SELECT * FROM paket LIMIT 100;

// 4. Use indexes on frequently queried columns
CREATE INDEX idx_username ON users(username);
```

### JavaScript Optimization
```javascript
// 1. Minimize DOM manipulation
// GOOD: Do once
let data = document.querySelectorAll('.item');

// BAD: Do in loop
for (let i = 0; i < 1000; i++) {
    document.querySelectorAll('.item');
}

// 2. Use event delegation
// GOOD: Single listener on parent
document.addEventListener('click', function(e) {
    if (e.target.matches('.button')) { }
});

// BAD: Listener on each element
document.querySelectorAll('.button').forEach(btn => {
    btn.addEventListener('click', fn);
});

// 3. Cache DOM queries
const modal = document.getElementById('modal');
// Use modal multiple times

// 4. Async loading
<script src="file.js" async></script>
```

### CSS Optimization
```css
/* 1. Use CSS variables for colors */
:root {
    --primary: #f97316;
}

/* 2. Use shorthand */
/* GOOD */
margin: 10px 5px;

/* BAD */
margin-top: 10px;
margin-right: 5px;
margin-bottom: 10px;
margin-left: 5px;

/* 3. Minimize specificity */
/* GOOD */
.button { }

/* BAD */
body > div > .container > .button { }

/* 4. Use flexbox/grid instead of float */
display: flex;  /* Modern & efficient */
```

---

## 📱 RESPONSIVE DESIGN TESTING

### Browser Testing
```
Desktop: 1920x1080, 1366x768
Tablet: 768x1024 (iPad)
Mobile: 375x667 (iPhone), 360x640 (Android)
```

### Chrome DevTools
```
1. Press F12
2. Click device toggle icon (Ctrl+Shift+M)
3. Select device
4. Test all interactions
5. Check console for errors
```

### Real Device Testing
```
1. Find your IP: ipconfig (Windows)
2. Device on same network
3. Access: http://192.168.1.X/Sistem%20paket
4. Test on actual screen
```

---

## 🔐 SECURITY CHECKLIST

```
☑ Password di-hash (SHA256 atau bcrypt)
☑ Gunakan prepared statement (prevent SQL injection)
☑ Validate input (server-side)
☑ Check user role (authorization)
☑ Sanitize output (prevent XSS)
☑ HTTPS di production
☑ Don't expose sensitive info (passwords, IDs)
☑ Limit file upload (type, size)
☑ Use CSRF token untuk form (opsional)
☑ Implement rate limiting (opsional)
```

---

## 📚 LEARNING RESOURCES

### PHP
- [PHP Official Docs](https://www.php.net/manual/)
- [W3Schools PHP](https://www.w3schools.com/php/)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)

### MySQL
- [MySQL Official Docs](https://dev.mysql.com/doc/)
- [SQL Tutorial](https://www.w3schools.com/sql/)

### JavaScript
- [MDN JavaScript](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
- [JavaScript.info](https://javascript.info/)

### Web Development
- [MDN Web Docs](https://developer.mozilla.org/)
- [W3Schools](https://www.w3schools.com/)

---

## 🎯 NEXT FEATURES TO ADD

### Easy (1-2 hours)
```
☐ Add email notification when paket status changes
☐ Add search functionality
☐ Add export to Excel
☐ Add dashboard chart/graph
```

### Medium (3-5 hours)
```
☐ Add user profile page
☐ Add change password
☐ Add pagination
☐ Add data sorting
☐ Add bulk operations
```

### Hard (5+ hours)
```
☐ Add real-time notification (WebSocket)
☐ Add map integration (Google Maps)
☐ Add SMS/WhatsApp notification
☐ Add payment gateway
☐ Add mobile app (React Native)
```

---

## 💡 PRO TIPS

### Workflow
```
1. Write code
2. Test immediately
3. Check console (F12)
4. Check database (PhpMyAdmin)
5. Add comments
6. Commit changes
```

### Code Quality
```
1. Use meaningful names
2. Keep functions small
3. DRY principle (Don't Repeat Yourself)
4. Comment complex logic
5. Test edge cases
```

### Git Workflow
```bash
# Initialize git (if not done)
git init

# Add all files
git add .

# Commit changes
git commit -m "Add feature X"

# View log
git log --oneline
```

---

## 🆘 GETTING HELP

### Debugging Steps
```
1. Read error message carefully
2. Check browser console (F12)
3. Check PHP error log
4. Check database in PhpMyAdmin
5. Search error on Google
6. Ask ChatGPT (describe the problem)
```

### Document Everything
```
✅ Keep notes about changes
✅ Screenshot errors & solutions
✅ Document new features added
✅ Record time spent on tasks
```

---

**Happy Coding! 🎉**

Semoga dokumentasi ini membantu Anda memahami dan mengembangkan sistem lebih lanjut!
