# 🏫 Sistem Antrian Lobby Sekolah

Aplikasi web sistem manajemen antrian untuk lobby sekolah yang sederhana, intuitif, dan mudah digunakan tanpa real-time broadcast atau fitur kompleks lainnya.

## 🎯 Fitur Utama

### 👥 Sistem Role-Based Access Control
- **Admin**: Mengelola user, layanan, reset antrian, dan melihat statistik
- **Operator**: Mengelola antrian harian (panggil, skip, selesai, tambah antrian)
- **Display**: Hanya akses ke halaman display monitor (read-only)
- **Kiosk**: Publik tanpa login untuk pengambilan nomor antrian

### 📊 Halaman Utama

#### 1. **Kiosk** (`/kiosk`)
- Pilih jenis layanan dengan tombol besar
- Input nama tamu
- Tampilkan nomor antrian
- Estimasi waktu tunggu
- Cetak slip (window.print())

#### 2. **Display Monitor** (`/display`)
- Nomor antrian yang sedang dipanggil (font besar)
- 5 nomor antrian berikutnya
- Dark theme Navy (#0B1F4B) + Gold (#F5A623)
- Auto-refresh setiap 5 detik via meta refresh
- Jam real-time JavaScript

#### 3. **Operator Dashboard** (`/operator/dashboard`)
- Statistik: Total / Dilayani / Menunggu
- Tombol: Panggil Berikutnya, Ulangi, Selesai, Skip
- Form tambah antrian manual
- Daftar antrian hari ini

#### 4. **Admin Dashboard** (`/admin/dashboard`)
- Statistik antrian per hari, per layanan, per operator
- Grafik sederhana dengan bar chart

#### 5. **Admin Pages**
- **Kelola User**: CRUD user dengan role dan status aktif/nonaktif
- **Kelola Layanan**: CRUD jenis layanan
- **Kelola Antrian**: Lihat/filter antrian, reset antrian hari ini

#### 6. **Login** (`/login`)
- Centralized authentication untuk semua role
- Redirect otomatis sesuai role

## 🗄️ Database Schema

### Users
```
id, name, email, password, role (enum: admin/operator/display), is_active, created_at, updated_at
```

### Services
```
id, name, is_active, created_at, updated_at
```

### Queues
```
id, queue_number (int), guest_name (string), service_id (FK), 
status (enum: waiting/called/served/skipped), 
operator_id (FK), queue_date, created_at, updated_at
```

## 🚀 Setup & Installation

### Prerequisites
- PHP 8.1+
- MySQL 8.0+
- Composer
- Node.js & npm

### Langkah Instalasi

1. **Clone atau Extract Project**
   ```bash
   cd imarsam/lobby
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install Node Dependencies**
   ```bash
   npm install
   ```

4. **Setup Environment File**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   Edit `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lobby
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan Migrations & Seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build Frontend Assets**
   ```bash
   npm run build
   # atau untuk development:
   npm run dev
   ```

8. **Jalankan Laravel Server**
   ```bash
   php artisan serve
   ```

   Akses aplikasi di: `http://localhost:8000`

## 👤 Default Credentials

| Role     | Email                    | Password   |
|----------|--------------------------|-----------|
| Admin    | admin@sekolah.sch.id     | admin123  |
| Operator | operator@sekolah.sch.id  | operator123 |
| Display  | display@sekolah.sch.id   | display123 |

> ⚠️ **PENTING**: Ubah password default setelah pertama kali login!

## 🛣️ Routes

### Public Routes
- `GET /` → Redirect ke `/kiosk`
- `GET /kiosk` → Form pengambilan nomor antrian
- `POST /kiosk/take` → Proses pengambilan nomor antrian
- `GET /login` → Form login
- `POST /login` → Proses login

### Authenticated Routes
- `GET /display` → Display monitor antrian

### Operator Routes (auth + operator middleware)
- `GET /operator/dashboard` → Dashboard operator
- `POST /operator/call-next` → Panggil antrian berikutnya
- `POST /operator/recall` → Ulangi panggilan
- `POST /operator/mark-served` → Tandai selesai
- `POST /operator/skip` → Lewati antrian
- `POST /operator/add-queue` → Tambah antrian manual

### Admin Routes (auth + admin middleware)
- `GET /admin/dashboard` → Dashboard admin
- `GET /admin/users` → Daftar user
- `POST /admin/users` → Buat user baru
- `GET /admin/users/create` → Form tambah user
- `GET /admin/users/{id}/edit` → Form edit user
- `PUT /admin/users/{id}` → Update user
- `DELETE /admin/users/{id}` → Hapus user
- `GET /admin/services` → Daftar layanan
- `POST /admin/services` → Buat layanan baru
- `PUT /admin/services/{id}` → Update layanan
- `DELETE /admin/services/{id}` → Hapus layanan
- `GET /admin/queues` → Daftar antrian dengan filter
- `POST /admin/queues/reset` → Reset antrian hari ini

## 🎨 UI/UX Design

### Color Scheme
- **Display Monitor**: Navy (#0B1F4B) + Gold (#F5A623)
- **Admin/Operator**: Indigo/Blue theme with Tailwind CSS
- **Kiosk**: Bright & friendly colors
- **Login**: Clean minimal design

### Technologies
- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS 4 + Alpine.js 3
- **Database**: MySQL 8.0
- **Auth**: Built-in Laravel + Role-based middleware

## 📋 Business Logic

### Nomor Antrian
- Auto-increment per hari, reset otomatis setiap hari baru
- Dibuat saat tamu mengambil nomor di kiosk atau operator menambah manual

### Call Next Logic
- Ambil antrian `status = 'waiting'` dengan `queue_number` terkecil
- Ubah status ke `'called'`
- Simpan `operator_id` dari user yang login
- Update `updated_at` timestamp

### Estimasi Waktu Tunggu
- Formula: `jumlah antrian waiting × 5 menit`
- Ditampilkan di kiosk saat ambil nomor
- Ditampilkan di display monitor

### User is_active
- User dengan `is_active = false` tidak bisa login
- Dicek di LoginController sebelum authenticate
- Admin bisa toggle status user di halaman kelola user

### Display Auto-Refresh
- Menggunakan `<meta http-equiv="refresh" content="5">` di layout
- Setiap 5 detik halaman di-refresh untuk update antrian
- Tidak menggunakan WebSocket atau broadcasting untuk kesederhanaan

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── AdminController.php
│   │   ├── UserController.php
│   │   ├── ServiceController.php
│   │   ├── AdminQueueController.php
│   │   ├── OperatorController.php
│   │   ├── DisplayController.php
│   │   └── KioskController.php
│   └── Middleware/
│       ├── AdminMiddleware.php
│       └── OperatorMiddleware.php
├── Models/
│   ├── User.php
│   ├── Queue.php
│   └── Service.php

resources/
├── css/
│   └── app.css
├── js/
│   ├── app.js
│   └── bootstrap.js
└── views/
    ├── auth/
    │   └── login.blade.php
    ├── admin/
    │   ├── dashboard.blade.php
    │   ├── users/
    │   │   ├── index.blade.php
    │   │   ├── create.blade.php
    │   │   └── edit.blade.php
    │   ├── services/
    │   │   └── index.blade.php
    │   └── queues/
    │       └── index.blade.php
    ├── operator/
    │   └── dashboard.blade.php
    ├── display/
    │   └── index.blade.php
    ├── kiosk/
    │   ├── index.blade.php
    │   └── result.blade.php
    └── layouts/
        ├── base.blade.php
        ├── app.blade.php
        └── display.blade.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2024_01_01_000003_create_services_table.php
│   ├── 2024_01_01_000004_create_queues_table.php
│   └── 2024_01_01_000005_add_role_to_users_table.php
└── seeders/
    └── DatabaseSeeder.php

routes/
└── web.php

bootstrap/
└── app.php (middleware configuration)
```

## 🔒 Security Checklist

- [x] Password hashing dengan bcrypt
- [x] CSRF protection on all forms
- [x] Input validation on all forms
- [x] Role-based authorization middleware
- [x] User is_active status check on login
- [x] Soft delete not used (simple delete)
- [ ] Rate limiting (optional untuk production)
- [ ] API key authentication (optional jika ada API)

## 📝 Common Tasks

### Menambah User Baru
1. Login sebagai Admin
2. Ke halaman "Kelola User"
3. Klik "Tambah User Baru"
4. Isi form dan pilih role
5. Klik "Simpan"

### Menambah Jenis Layanan
1. Login sebagai Admin
2. Ke halaman "Kelola Layanan"
3. Isi form nama layanan
4. Klik "Tambah"

### Operator Mengambil & Melayani Antrian
1. Login sebagai Operator
2. Di dashboard operator
3. Klik "Panggil Berikutnya" untuk ambil antrian berikutnya
4. Klik "Ulangi Panggilan" jika perlu panggil ulang
5. Klik "Tandai Selesai" setelah melayani
6. Atau klik "Lewati" jika tamu tidak datang

### Reset Antrian (Jika Diperlukan)
1. Login sebagai Admin
2. Ke halaman "Kelola Antrian"
3. Klik tombol "Reset Antrian" di atas
4. Konfirmasi reset

## 🐛 Troubleshooting

### Error: "Call to undefined function App\Models\Queue::today()"
**Solusi**: Pastikan sudah menjalankan migrations:
```bash
php artisan migrate
```

### Error: "SQLSTATE[HY000]: General error: 1030 Got error..."
**Solusi**: Pastikan database sudah dibuat dan konfigurasi `.env` sudah benar.

### Display tidak auto-refresh
**Solusi**: Reload halaman manual atau periksa apakah meta refresh sudah di-load.

### User tidak bisa login
**Solusi**: 
- Pastikan `is_active` user adalah `true`
- Cek apakah email dan password benar
- Periksa apakah user sudah di-create di database

## 📞 Support & Contact

Untuk pertanyaan atau issue, hubungi tim IT sekolah.

## 📄 License

Project ini dibuat untuk keperluan internal sekolah.

---

**Dibuat dengan ❤️ untuk Sistem Antrian Lobby Sekolah**

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
