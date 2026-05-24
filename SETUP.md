# 📋 Setup & Installation Guide - Sistem Antrian Lobby

Panduan lengkap untuk setup dan menjalankan aplikasi Sistem Antrian Lobby Sekolah.

## ✅ Pre-requisites

Pastikan Anda memiliki yang berikut terinstall:
- **PHP 8.1 atau lebih baru** (cek: `php -v`)
- **MySQL 8.0 atau lebih baru** (cek: `mysql -V`)
- **Composer** (cek: `composer -V`)
- **Node.js & npm** (cek: `node -v` dan `npm -v`)
- **Git** (cek: `git --version`)

## 🚀 Langkah-Langkah Setup

### 1. Clone / Extract Project
```bash
cd c:\imarsam\lobby
```

### 2. Install PHP Dependencies
```bash
composer install
```

Jika mengalami error memory, gunakan:
```bash
php -d memory_limit=-1 composer install
```

### 3. Install Node Dependencies
```bash
npm install
```

### 4. Setup Environment File
```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lobby
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

Output seharusnya: `Application key [base64:xxxxx] set successfully.`

### 6. Buat Database
Di MySQL client, jalankan:
```sql
CREATE DATABASE lobby CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau gunakan command line:
```bash
mysql -u root -p -e "CREATE DATABASE lobby CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Jalankan Migrations & Seeder
```bash
php artisan migrate:fresh --seed
```

Output seharusnya menampilkan:
```
✓ Seeding database.
✓ Database migrations completed.
```

**⚠️ WARNING**: Opsi `--fresh` akan menghapus semua data yang ada. Untuk menambah data tanpa menghapus, gunakan:
```bash
php artisan migrate --seed
```

### 8. Build Frontend Assets

#### Option A: Production Build
```bash
npm run build
```

#### Option B: Development Mode (dengan auto-reload)
```bash
npm run dev
```

Jalankan di terminal terpisah jika menggunakan mode development.

### 9. Jalankan Laravel Development Server
```bash
php artisan serve
```

Output seharusnya:
```
   INFO  Server running on [http://127.0.0.1:8000]
```

### 10. Akses Aplikasi

Buka browser dan kunjungi:
- **Halaman Kiosk**: http://localhost:8000/kiosk
- **Halaman Login**: http://localhost:8000/login
- **Display Monitor**: http://localhost:8000/display (setelah login)

## 👤 Login Credentials

Setelah seeding, gunakan akun berikut untuk login:

| Role     | Email                    | Password   |
|----------|--------------------------|-----------|
| Admin    | admin@sekolah.sch.id     | admin123  |
| Operator | operator@sekolah.sch.id  | operator123 |
| Display  | display@sekolah.sch.id   | display123 |

### ⚠️ IMPORTANT: Ubah Password Setelah Login!

1. Logout
2. Login dengan akun Operator
3. Logout
4. Login dengan akun Display
5. Ubah password semua akun di halaman admin

## 🐛 Troubleshooting

### Error: "Composer could not find compatible versions"
**Solusi**:
```bash
composer install --ignore-platform-reqs
```

### Error: "Connection refused" (Database)
**Cek**:
1. Pastikan MySQL server berjalan
2. Periksa konfigurasi di `.env`
3. Jalankan: `php artisan migrate --fresh --seed`

### Error: "CSRF token mismatch"
**Solusi**:
1. Clear Laravel cache: `php artisan config:clear`
2. Clear view cache: `php artisan view:clear`
3. Refresh browser

### Error: "Class 'App\Models\Service' not found"
**Solusi**:
```bash
composer dump-autoload
php artisan config:clear
```

### Display tidak auto-refresh
**Cek**:
1. Meta refresh sudah di-set di layout
2. Browser tidak dalam mode offline
3. Coba refresh manual (F5)

### npm run build gagal
**Solusi**:
```bash
npm install
npm run build
```

Jika masih gagal, coba hapus `node_modules` dan install ulang:
```bash
rm -rf node_modules
npm install
npm run build
```

### Port 8000 sudah terpakai
Gunakan port lain:
```bash
php artisan serve --port=8001
```

## 🔧 Konfigurasi Lanjutan

### Mengubah Nama Sekolah
Edit di view yang sesuai:
- `resources/views/layouts/display.blade.php` (line: "🏫 Sistem Antrian Lobby")
- `resources/views/auth/login.blade.php` (line: "Sekolah Anda")

### Mengubah Estimasi Waktu Per Antrian
Edit di file `app/Models/Queue.php`:
```php
public static function estimateWaitTime()
{
    $waitingCount = self::today()->waiting()->count();
    return $waitingCount * 5; // Ubah 5 ke nilai lain (dalam menit)
}
```

### Mengubah Interval Auto-Refresh Display
Edit di file `resources/views/layouts/display.blade.php`:
```html
<meta http-equiv="refresh" content="5"> <!-- Ubah 5 ke nilai lain (dalam detik) -->
```

### Menambah Role Baru
1. Update migration `create_users_table` untuk menambah role di enum
2. Buat middleware baru di `app/Http/Middleware/`
3. Register di `bootstrap/app.php`
4. Update routes & controllers

## 📊 Database Commands

### Backup Database
```bash
mysqldump -u root -p lobby > backup_lobby.sql
```

### Restore Database
```bash
mysql -u root -p lobby < backup_lobby.sql
```

### Reset Database Sepenuhnya
```bash
php artisan migrate:reset
php artisan migrate --seed
```

### Jalankan Migration Spesifik
```bash
php artisan migrate:refresh --step=1
```

## 🎨 Customization

### Mengubah Warna Display Monitor
Edit di `resources/views/layouts/display.blade.php` section `<style>`:
```css
body {
    background: linear-gradient(135deg, #0B1F4B 0%, #1a3a7a 100%); /* Ubah warna */
    color: #f5a623; /* Ubah warna teks */
}
```

### Menambah Custom CSS Global
Edit `resources/css/app.css`:
```css
@import 'tailwindcss';
@import './custom.css'; /* Tambahkan custom CSS */
```

## 📱 Responsive Design

Aplikasi ini responsive untuk:
- ✅ Desktop (1920x1080 dan lebih besar)
- ✅ Tablet (768px dan lebih besar)
- ✅ Mobile (Kiosk & Login page)

Untuk testing responsive, gunakan DevTools browser (F12).

## 🔐 Security Tips

1. **Ubah APP_KEY** jika di-clone dari repo lain:
   ```bash
   php artisan key:generate
   ```

2. **Gunakan HTTPS di Production**:
   - Update `APP_URL` di `.env` ke `https://...`
   - Setup SSL certificate

3. **Disable Debug di Production**:
   ```
   APP_DEBUG=false
   ```

4. **Atur Strong Passwords** untuk semua user

5. **Regular Backup** database

6. **Update Dependencies**:
   ```bash
   composer update
   npm update
   ```

## 📈 Performance Tips

### Optimize Assets
```bash
npm run build  # Untuk production
```

### Cache Configuration
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

## 🚀 Deployment (Production)

### Recommended Server Setup
- PHP 8.1+ dengan extensions: mysql, json, mbstring, tokenizer, xml, ctype
- MySQL 8.0+
- Nginx or Apache
- SSL Certificate

### Deployment Steps
1. Clone repo ke server
2. Copy `.env.example` ke `.env`
3. Update `.env` dengan konfigurasi production
4. `composer install --no-dev`
5. `php artisan key:generate`
6. `php artisan migrate --seed`
7. `npm install && npm run build`
8. `php artisan config:cache`
9. Set proper file permissions
10. Setup web server (Nginx/Apache)

### Example Nginx Config
```nginx
server {
    listen 80;
    server_name antrian.sekolah.sch.id;

    root /var/www/lobby/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 📞 Support

Untuk masalah teknis:
1. Cek dokumentasi di README.md
2. Cek Laravel documentation: https://laravel.com/docs
3. Hubungi tim IT sekolah

## 📝 Version Info

- **Laravel**: 11
- **PHP**: 8.1+
- **MySQL**: 8.0+
- **Tailwind CSS**: 4.0
- **Alpine.js**: 3.x
- **Node.js**: 18+ (recommended)

---

**Last Updated**: 2024
**Maintained By**: Tim IT Sekolah
