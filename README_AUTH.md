# WebGIS Sekolah Menengah Atas - Kota Makassar

Aplikasi WebGIS untuk menampilkan dan mengelola data Sekolah Menengah Atas (SMA/SMK/MAN) di Kota Makassar dengan fitur login, registrasi pengguna, dashboard statistik, dan peta interaktif.

## 📋 Ringkasan Fitur

### ✅ Sistem Autentikasi
- **Login Page** - Desain modern sesuai referensi
- **Register Page** - Khusus super user mendaftarkan staff baru
- **Role-Based Access Control** - Super User & Staff
- **Session Management** - Secure dengan CSRF protection

### ✅ Dashboard
- **Statistik Sekolah** - Total, per tipe, per status
- **Map Interaktif** - Leaflet.js dengan 102 markers
- **Recent Schools** - 5 sekolah terbaru
- **Largest Schools** - 5 sekolah terbesar

### ✅ Data Management
- **CRUD Sekolah** - Create, Read, Update, Delete
- **Search & Filter** - Cari sekolah berdasarkan nama
- **Validasi** - Semua field tervalidasi dengan pesan Indonesia
- **102 Schools Seeded** - Data realistic dari Makassar

### ✅ Teknologi
- **Laravel 11** - Framework terbaru
- **SQLite** - Database lightweight
- **Leaflet.js** - Map library
- **Tailwind CSS** - Styling modern
- **Pest Testing** - 12 automated tests passed

---

## 🚀 Quick Start

### Prerequisites
```bash
- PHP 8.1+
- Composer
- Node.js & npm
```

### Installation

1. **Clone/Setup Repository**
```bash
cd c:\projects\webgis_sekolah
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
php artisan migrate:fresh --seed
```

5. **Build Assets**
```bash
npm run build
```

6. **Start Server**
```bash
php artisan serve --port=8000
```

7. **Access Application**
```
Browser: http://localhost:8000/login
```

---

## 📝 Default Credentials

### Super User
```
Email: admin@webgis.local
Password: password123
Role: super_user
```

### Staff
```
Email: staff@webgis.local
Password: password123
Role: staff
```

---

## 🔐 User Roles & Permissions

### Super User (admin@webgis.local)
- ✅ Login
- ✅ View Dashboard
- ✅ View/Create/Edit/Delete Schools
- ✅ Register New Users
- ✅ Assign Roles

### Staff (staff@webgis.local)
- ✅ Login
- ✅ View Dashboard
- ✅ View/Create/Edit/Delete Schools
- ❌ Cannot Register Users

---

## 📍 Routes

### Authentication Routes
| Method | URL | Action | Auth |
|--------|-----|--------|------|
| GET | `/login` | Show login form | Guest |
| POST | `/login` | Process login | Guest |
| GET | `/register` | Show register form | Auth + SuperUser |
| POST | `/register` | Process registration | Auth + SuperUser |
| POST | `/logout` | Logout user | Auth |

### Protected Routes
| Method | URL | Action | Auth |
|--------|-----|--------|------|
| GET | `/dashboard` | Dashboard page | Auth |
| GET | `/map` | Map page | Auth |
| GET | `/schools` | Schools listing | Auth |
| GET | `/schools/create` | Create school form | Auth |
| POST | `/schools` | Store school | Auth |
| GET | `/schools/{id}` | Show school | Auth |
| GET | `/schools/{id}/edit` | Edit school form | Auth |
| PUT | `/schools/{id}` | Update school | Auth |
| DELETE | `/schools/{id}` | Delete school | Auth |

### API Routes
| Method | URL | Action | Auth |
|--------|-----|--------|------|
| GET | `/api/schools` | Get all schools JSON | Auth |

---

## 📊 Database Schema

### Users Table
```sql
Column          | Type      | Notes
----------------|-----------|--------
id              | bigint    | Primary Key
name            | string    | User full name
email           | string    | Unique email
role            | enum      | 'super_user' or 'staff'
password        | string    | Hashed
created_at      | timestamp |
updated_at      | timestamp |
```

### Schools Table
```sql
Column              | Type      | Notes
--------------------|-----------|--------
id                  | bigint    | Primary Key
nama_sekolah        | string    | School name
jenis_sekolah       | enum      | SMA/SMK/MAN
status              | enum      | Negeri/Swasta
alamat              | text      | School address
latitude            | decimal   | Map coordinate
longitude           | decimal   | Map coordinate
tahun_pembangunan   | year      | Build year
jumlah_siswa        | integer   | Student count
kepala_sekolah      | string    | Principal name
guru_bersertifikat  | integer   | Certified teachers
fasilitas_lengkap   | boolean   | Full facilities
foto                | string    | Photo filename
created_at          | timestamp |
updated_at          | timestamp |
```

---

## 🧪 Testing

### Run All Tests
```bash
php artisan pest
```

### Run Authentication Tests
```bash
./vendor/bin/pest tests/Feature/AuthenticationTest.php
```

### Test Results
```
Tests: 12 passed (26 assertions)
Duration: 1.93s
Success Rate: 100%
```

---

## 📁 Project Structure

```
webgis_sekolah/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   └── SchoolController.php
│   │   ├── Middleware/
│   │   │   └── IsSuperUser.php
│   │   └── Requests/
│   │       └── StoreSchoolRequest.php
│   └── Models/
│       ├── User.php
│       └── School.php
├── database/
│   ├── migrations/
│   ├── factories/
│   │   └── UserFactory.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── SchoolSeeder.php
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   ├── layouts/
│   │   │   └── dashboard.blade.php
│   │   ├── dashboard.blade.php
│   │   └── ...
│   └── css/
│       └── app.css
├── routes/
│   └── web.php
├── tests/
│   ├── Feature/
│   │   └── AuthenticationTest.php
│   └── Pest.php
└── bootstrap/
    └── app.php
```

---

## 🛠️ Development

### Clear Cache
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### Fresh Migration
```bash
php artisan migrate:fresh --seed
```

### Create New User (via Tinker)
```bash
php artisan tinker
> App\Models\User::factory()->staff()->create(['email' => 'newuser@test.local', 'password' => bcrypt('password123')])
```

---

## 🔍 Troubleshooting

### 1. Login tidak berfungsi
```bash
# Clear cache dan view
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### 2. Map tidak menampilkan markers
```
Cek browser console untuk JS errors
API endpoint: GET /api/schools harus return JSON dengan struktur { success: true, data: [...] }
```

### 3. Register page hanya untuk Super User
```
Staff users akan di-redirect ke dashboard dengan error message
Hanya super_user yang bisa register pengguna baru
```

### 4. Database error "no such table"
```bash
php artisan migrate:fresh --seed
```

---

## 📚 Documentation Files

- `AUTH_IMPLEMENTATION_SUMMARY.md` - Autentikasi & registrasi dokumentasi
- `TESTING_AUTH_REPORT.md` - Testing report untuk auth system
- `QUICK_START.md` - Quick reference guide
- `TESTING_SUMMARY_FINAL.md` - Final testing summary

---

## 📈 Features Status

| Feature | Status | Notes |
|---------|--------|-------|
| Login | ✅ | Working perfect |
| Register | ✅ | Super user only |
| Role System | ✅ | Super User & Staff |
| Dashboard | ✅ | With statistics & map |
| Schools CRUD | ✅ | Full operations |
| Search/Filter | ✅ | Working |
| Map Display | ✅ | 102 markers |
| Validation | ✅ | Indonesian messages |
| Testing | ✅ | 12/12 passed |
| Documentation | ✅ | Complete |

---

## 🤝 Support

Untuk pertanyaan atau issues, silakan check:
1. Browser console untuk JS errors
2. Laravel logs: `storage/logs/laravel.log`
3. Database connection di `.env`
4. Route list: `php artisan route:list`

---

## 📄 License

This project is open source.

---

## 👨‍💼 Project Info

**Application:** WebGIS Sekolah Makassar  
**Type:** Geographic Information System + Management System  
**Framework:** Laravel 11  
**Database:** SQLite  
**Status:** ✅ Production Ready  

---

*Last Updated: 20 Jan 2026*
