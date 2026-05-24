# 🎯 Fitur-Fitur Sistem Antrian Lobby

Dokumentasi lengkap semua fitur aplikasi Sistem Antrian Lobby Sekolah.

## 📊 1. Kiosk Publik (`/kiosk`)

### Deskripsi
Halaman publik tanpa login yang memungkinkan tamu mengambil nomor antrian.

### Fitur
- ✅ Pilih jenis layanan (tombol dengan ikon)
- ✅ Input nama tamu
- ✅ Automatic queue number generation
- ✅ Estimasi waktu tunggu
- ✅ Cetak slip (window.print())
- ✅ Mobile-friendly design
- ✅ Bright & cheerful colors

### Flow
1. Tamu membuka `/kiosk`
2. Pilih layanan (Administrasi, BK, Kepala Sekolah, dll)
3. Input nama
4. Klik "Ambil Nomor Antrian"
5. Lihat nomor + estimasi waktu tunggu
6. Cetak slip (optional)
7. Tunggu di ruang tunggu sambil pantau display

### Database
- Buat record baru di table `queues`
- Auto-increment `queue_number` per hari
- Set `status = 'waiting'`
- Set `queue_date = today()`

---

## 🖥️ 2. Display Monitor (`/display`)

### Deskripsi
Halaman khusus untuk ditampilkan di TV/Monitor di lobby sekolah.

### Fitur
- ✅ Nomor antrian yang sedang dipanggil (BESAR, jelas)
- ✅ Nama tamu yang sedang dilayani
- ✅ Jenis layanan
- ✅ 5 nomor antrian berikutnya dalam grid
- ✅ Nama & layanan dari antrian berikutnya
- ✅ Jam real-time (JavaScript)
- ✅ Dark theme (Navy #0B1F4B + Gold #F5A623)
- ✅ Auto-refresh setiap 5 detik (meta refresh)
- ✅ Estimasi waktu tunggu total

### Design
```
┌─────────────────────────────────────┐
│   🏫 Sistem Antrian Lobby          │
│       12:34:56                      │
├─────────────────────────────────────┤
│                                     │
│    Nomor Yang Dipanggil             │
│                                     │
│           [123]                     │
│      John Doe                       │
│      📍 Administrasi                │
│                                     │
├─────────────────────────────────────┤
│                                     │
│   📊 Antrian Berikutnya (5)         │
│                                     │
│  [124]    [125]   [126]   ...      │
│   Tamu1    Tamu2   Tamu3            │
│   Service1 Service2 Service3        │
│                                     │
└─────────────────────────────────────┘
```

### URL & Auth
- **URL**: `/display`
- **Auth**: Required (login dahulu)
- **Akses**: Semua role yang login
- **Daftar**: Display user dengan role `display`

### Refresh Logic
- Uses `<meta http-equiv="refresh" content="5">`
- Server-side refresh (no WebSocket)
- Sederhana & reliable

---

## 📋 3. Operator Dashboard (`/operator/dashboard`)

### Deskripsi
Dashboard untuk operator yang mengelola antrian real-time.

### Statistik
- **Total Hari Ini**: Jumlah semua antrian hari ini
- **Sudah Dilayani**: Antrian dengan status `served`
- **Masih Menunggu**: Antrian dengan status `waiting`

### Control Panel - Antrian Saat Ini

#### 3.1 Panggil Berikutnya
- **Button**: "➡️ Panggil Berikutnya"
- **Logic**:
  1. Cari antrian `today()` dengan `status = 'waiting'` (oldest first)
  2. Update status ke `called`
  3. Set `operator_id = auth()->id()`
  4. Update `updated_at`
  5. Tampilkan di display
- **Response**: JSON success/error

#### 3.2 Ulangi Panggilan
- **Button**: "🔔 Ulangi Panggilan"
- **Logic**:
  1. Cari antrian `status = 'called'` (current)
  2. Update `updated_at` (untuk trigger refresh)
  3. Trigger ulang tampilan di display
- **Use Case**: Tamu tidak mendengar panggilan pertama

#### 3.3 Tandai Selesai
- **Button**: "✓ Tandai Selesai"
- **Logic**:
  1. Cari antrian `status = 'called'` (current)
  2. Update status ke `served`
  3. Reload page untuk update statistik
- **Use Case**: Tamu sudah selesai dilayani

#### 3.4 Lewati / Skip
- **Button**: "⊘ Lewati"
- **Logic**:
  1. Cari antrian `status = 'called'` (current)
  2. Update status ke `skipped`
  3. Confirm dialog
  4. Reload page
- **Use Case**: Tamu tidak datang, lewat ke antrian berikutnya

### Form: Tambah Antrian Manual
- **Input**: 
  - Nama tamu (text)
  - Pilih layanan (select)
- **Validasi**:
  - Nama required, max 255 chars
  - Service required & must exist
- **Logic**:
  - Auto generate `queue_number`
  - Set `status = 'waiting'`
  - Set `queue_date = today()`
- **Use Case**: Operator menambah antrian manual (misalnya untuk tamu yang didatangkan khusus)

### Tabel Antrian Hari Ini
- Tampilkan semua antrian hari ini
- Kolom: No., Nama, Layanan, Status, Waktu dibuat
- Sort by queue_number (ascending)
- Status badges dengan warna berbeda:
  - ⏳ **Menunggu** = Yellow
  - 📢 **Dipanggil** = Blue
  - ✓ **Dilayani** = Green
  - ⊘ **Di-skip** = Gray

---

## 👤 4. Admin Dashboard (`/admin/dashboard`)

### Statistik Cards
- **Total Antrian Hari Ini**: COUNT all queues today
- **Sudah Dilayani**: COUNT queues with status='served'
- **Masih Menunggu**: COUNT queues with status='waiting'

### Charts

#### 4.1 Antrian Per Layanan
Bar chart horizontal showing:
```
Administrasi    ████████ (8)
BK              ██████ (6)
Kepala Sekolah  ██ (2)
TU              ████████████ (12)
Lainnya         ███ (3)
```

#### 4.2 Antrian Per Operator
Bar chart showing queues handled by each operator today.

### Shortcuts (Card Grid)
Quick access buttons:
- 👥 **Kelola User** → `/admin/users`
- 🏢 **Kelola Layanan** → `/admin/services`
- 📋 **Kelola Antrian** → `/admin/queues`
- 🖥️ **Display** → `/display`

---

## 👥 5. Kelola User (`/admin/users`)

### 5.1 Daftar User
- **Table**: Nama, Email, Role, Status, Aksi
- **Pagination**: 15 per halaman
- **Aksi**:
  - ✏️ Edit user
  - 🗑️ Hapus user (dengan confirm)

### 5.2 Tambah User
- **Form fields**:
  - Nama (required, string, max 255)
  - Email (required, email, unique)
  - Password (required, min 6, confirmed)
  - Role (required, enum: admin/operator/display)
  - Checkbox: "Aktifkan User" (default: unchecked)
- **Validasi**: Backend validation
- **Action**: Redirect ke list + success message

### 5.3 Edit User
- **Form fields**: Sama seperti tambah, tapi password optional
- **Password**: Jika kosong, tidak update password
- **Role**: Bisa diubah
- **Status**: Toggle aktif/nonaktif
- **Action**: Redirect ke list + success message

### 5.4 Hapus User
- **Confirmation**: "Yakin hapus user ini?"
- **Prevent**: Tidak bisa hapus akun sendiri (auth()->id() check)
- **Action**: Delete + redirect + success message

---

## 🏢 6. Kelola Layanan (`/admin/services`)

### 6.1 Daftar Layanan
- **Table**: Nama, Status (Active/Inactive), Aksi
- **Pagination**: 15 per halaman
- **Aksi**:
  - ✏️ Edit (modal form)
  - 🗑️ Hapus (inline form dengan confirm)

### 6.2 Tambah Layanan (Form atas/samping)
- **Input**: 
  - Nama (required, string, unique)
  - Checkbox: "Aktif" (default: checked)
- **Validasi**: Backend validation
- **Action**: Add + refresh list + success message

### 6.3 Edit Layanan (Modal)
- **Modal form** dengan fields:
  - Nama (required)
  - Checkbox: "Aktif"
- **Action**: Update + refresh list + success message

### 6.4 Hapus Layanan
- **Confirmation**: "Yakin hapus layanan ini?"
- **Action**: Delete + refresh list + success message

---

## 📊 7. Kelola Antrian (`/admin/queues`)

### 7.1 Filters
- **Status Filter**: Semua / Menunggu / Dipanggil / Dilayani / Di-skip
- **Service Filter**: Semua layanan (dropdown)
- **Operator Filter**: Semua operator (dropdown)
- **Apply**: Auto-submit saat pilihan berubah

### 7.2 Daftar Antrian
- **Columns**: No., Nama, Layanan, Status, Operator, Waktu
- **Sort**: By queue_number (default)
- **Pagination**: 20 per halaman
- **Status Badges**: Warna berbeda untuk setiap status

### 7.3 Reset Antrian Hari Ini
- **Button**: "🔄 Reset Antrian"
- **Confirmation**: "Yakin ingin me-reset semua antrian hari ini?"
- **Logic**: 
  - Update semua queues hari ini → status='skipped'
  - Atau delete semua (tergantung requirement)
- **Use Case**: End of day cleanup atau emergency reset

---

## 🔐 8. Authentication & Authorization

### 8.1 Login (`/login`)
- **Form**: Email + Password + Remember Me
- **Validation**:
  - Email: required, email format
  - Password: required
- **Checks**:
  1. Cek user exists dengan email
  2. Cek `is_active = true` (jika false, reject)
  3. Verify password
- **Redirect**:
  - Admin → `/admin/dashboard`
  - Operator → `/operator/dashboard`
  - Display → `/display`
  - Lainnya → `/`

### 8.2 Middleware
- **AdminMiddleware**: Cek `auth()->user()->role === 'admin'`
- **OperatorMiddleware**: Cek `auth()->user()->role === 'admin' OR 'operator'`
- All other routes: require auth

### 8.3 Logout
- **POST** `/logout` (via form button)
- Invalidate session
- Redirect ke login

---

## 🔄 Data Flow & Business Logic

### Queue Number Generation
```
Setiap hari baru → reset ke 1
Urutan:
- Morning: 001, 002, 003, ...
- Siang: 101, 102, 103, ... (if reset)
- atau continuous: 1, 2, 3, ... hingga akhir hari
```

### Estimasi Waktu Tunggu
```
Formula: (jumlah antrian waiting) × 5 menit
Contoh: 10 antrian waiting → 50 menit estimasi
Ditampilkan di: kiosk, display, setiap antrian update
```

### Status Workflow
```
[Created]
   ↓
Waiting (tamu ambil nomor atau operator tambah)
   ↓
Called (operator tekan "Panggil Berikutnya")
   ├─ Recall (tamu tidak dengar, panggil ulang)
   ├─ Served (selesai, tamu datang)
   └─ Skipped (tamu tidak datang/lewat)
```

---

## 🎨 UI/UX Features

### 1. Responsive Design
- ✅ Desktop (1920+)
- ✅ Tablet (768+)
- ✅ Mobile (Kiosk page)

### 2. Accessibility
- ✅ Large fonts di display
- ✅ High contrast colors
- ✅ Clear visual hierarchy
- ✅ Easy-to-read typography

### 3. Error Handling
- ✅ Form validation messages
- ✅ Toast notifications untuk success/error
- ✅ User-friendly error messages
- ✅ Confirmation dialogs untuk destructive actions

### 4. Loading States
- ✅ Button disable saat process
- ✅ Loading indicators
- ✅ Smooth page transitions

---

## 📱 Mobile Optimizations

### Kiosk Page
- ✅ Large tap targets (60px minimum)
- ✅ Mobile-first design
- ✅ Touch-friendly buttons
- ✅ Landscape/portrait support

### Display
- ✅ Readable dari jarak jauh
- ✅ Large fonts
- ✅ High contrast
- ✅ Minimal text

---

## ⚡ Performance Optimizations

### 1. Database Queries
- Indexed: `queue_date`, `status`
- Select only needed fields
- N+1 query prevention (eager loading)

### 2. Caching
- Session-based (no cache headers untuk antrian real-time)
- Database sessions

### 3. Frontend
- Minimal JS (Alpine.js is lightweight)
- CSS via Tailwind (utility classes)
- No heavy dependencies

---

## 🔒 Security Features

### 1. Authentication
- Bcrypt password hashing
- CSRF protection on all forms
- Session-based auth

### 2. Authorization
- Role-based middleware
- Admin-only operations
- User status checks

### 3. Input Validation
- Backend validation on all forms
- Max lengths enforced
- Enum validation untuk role & status

### 4. SQL Injection Prevention
- Eloquent ORM (parameterized queries)
- No raw SQL in controllers

---

## 🚀 Performance Metrics

- Page Load: < 2 seconds
- Display Refresh: 5 seconds (configurable)
- Form Submission: < 1 second
- Dashboard Stats: < 1 second

---

**Dokumentasi Lengkap Fitur Sistem Antrian Lobby**
