# 🗺️ WebGIS - Sistem Manajemen Data Sekolah Menengah Atas Makassar

**Versi:** 1.0.0  
**Platform:** Laravel 12.47.0 + SQLite + Leaflet.js 1.9.4  
**Status:** ✅ Production Ready

---

## 📋 Daftar Fitur

### Fitur Utama
- ✅ **Peta Interaktif** - Visualisasi 102+ sekolah di Kota Makassar dengan Leaflet.js
- ✅ **CRUD Sekolah** - Tambah, edit, hapus data sekolah dengan validasi lengkap
- ✅ **Upload Foto** - Upload foto sekolah dengan drag-drop dan preview
- ✅ **Interactive Map** - Klik peta untuk auto-fill koordinat latitude/longitude
- ✅ **Konfirmasi Modal** - Popup konfirmasi sebelum menyimpan data ke database
- ✅ **API RESTful** - Endpoint `/api/schools` untuk integrasi eksternal
- ✅ **Database SQLite** - Struktur database yang modular dan siap berkembang

---

## 🚀 Cara Menjalankan

### 1. Persiapan Awal
```bash
cd c:\projects\webgis_sekolah

# Install dependencies (jika belum)
composer install
npm install

# Generate application key
php artisan key:generate
```

### 2. Setup Database
```bash
# Jalankan migrasi
php artisan migrate --force

# Jalankan seeder (100 data sekolah)
php artisan db:seed --class=SchoolSeeder

# Buat symlink untuk storage
php artisan storage:link
```

### 3. Jalankan Server
```bash
# Terminal 1: Laravel Server
php artisan serve --port=8000

# Terminal 2: Vite (untuk development)
npm run dev
```

### 4. Akses Aplikasi
- **Dashboard:** http://localhost:8000/schools
- **Peta:** http://localhost:8000/map
- **API:** http://localhost:8000/api/schools

---

## 📁 Struktur File Penting

```
webgis_sekolah/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── SchoolController.php       ← CRUD Controller
│   │   │   └── SchoolApiController.php    ← API Controller
│   │   └── Requests/
│   │       └── StoreSchoolRequest.php     ← Form Validation
│   └── Models/
│       └── School.php                     ← Model Sekolah
├── database/
│   ├── migrations/
│   │   ├── create_schools_table.php       ← Tabel utama
│   │   └── add_foto_to_schools_table.php  ← Migrasi foto
│   └── seeders/
│       └── SchoolSeeder.php               ← 100 data sekolah
├── resources/views/
│   ├── schools/
│   │   ├── index.blade.php                ← Daftar tabel
│   │   ├── create.blade.php               ← Form tambah + map
│   │   └── edit.blade.php                 ← Form edit + map
│   └── map/
│       └── index.blade.php                ← Peta utama
├── routes/
│   ├── web.php                            ← Web routes
│   └── api.php                            ← API routes
└── storage/
    └── public/schools/                    ← Folder foto sekolah
```

---

## 🎯 Fitur Detail

### Peta Sekolah (/map)
```
Dashboard menampilkan:
├── Statistik
│   ├── Total Sekolah: 102
│   ├── Total Siswa: 100,000+
│   ├── Sekolah Negeri: 30+
│   └── Sekolah Swasta: 70+
└── Peta Interaktif
    ├── 102 markers dengan warna berbeda
    ├── Popup menampilkan info lengkap saat diklik
    └── Zoom & Pan untuk navigasi
```

### Form Tambah Sekolah (/schools/create)
```
Layout 3 Kolom:
├── KOLOM 1-2: Form Input
│   ├── Nama Sekolah (text, required)
│   ├── Alamat (textarea, required)
│   ├── Latitude (number, required)
│   ├── Longitude (number, required)
│   ├── Tahun Pembangunan (number, required)
│   ├── Jumlah Siswa (number, required)
│   ├── Kepala Sekolah (text, required)
│   └── Foto Sekolah (file, optional)
│       └── Drag-drop + Preview
│
└── KOLOM 3: Peta Interaktif
    ├── Klik peta → auto-fill lat/lng
    ├── Marker menampilkan koordinat
    └── Map info panel dengan status
```

### Fitur Validasi
```
Validasi dilakukan:
├── Client-side (JavaScript)
│   ├── Cek field wajib terisi
│   └── Validasi format email, number
│
└── Server-side (FormRequest)
    ├── nama_sekolah: required|string|max:255
    ├── alamat: required|string
    ├── latitude: required|numeric|between:-90,90
    ├── longitude: required|numeric|between:-180,180
    ├── tahun_pembangunan: required|numeric
    ├── jumlah_siswa: required|numeric
    ├── kepala_sekolah: required|string|max:255
    └── foto: nullable|image|mimes:jpeg,png,jpg,gif|max:2048
```

### Konfirmasi Modal
```
Sebelum data disimpan, user melihat:
├── Ringkasan data yang akan disimpan
├── Nama Sekolah, Alamat
├── Koordinat (Latitude, Longitude)
├── Tahun Pembangunan, Jumlah Siswa
├── Kepala Sekolah
└── Nama file foto (jika ada)

Tombol:
├── "Simpan" → Kirim form ke server
└── "Batal" → Tutup modal tanpa simpan
```

---

## 🔌 API Documentation

### GET /api/schools
Mengambil semua data sekolah dalam format JSON.

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama_sekolah": "SMA Negeri 1 Makassar",
      "alamat": "Jalan Sudirman No. 1, Makassar",
      "latitude": -5.154,
      "longitude": 119.404,
      "tahun_pembangunan": 1991,
      "jumlah_siswa": 216,
      "kepala_sekolah": "Drs. Ahmad Yani, M.Pd",
      "foto": null,
      "created_at": "2026-01-19T03:35:20.000000Z",
      "updated_at": "2026-01-19T03:35:20.000000Z"
    }
    // ... 101 items lebih
  ],
  "count": 102
}
```

---

## 📊 Database Schema

### Tabel: schools
```sql
CREATE TABLE schools (
  id BIGINT PRIMARY KEY,
  nama_sekolah VARCHAR(255) NOT NULL,
  alamat TEXT NOT NULL,
  latitude DECIMAL(10, 8) NOT NULL,
  longitude DECIMAL(11, 8) NOT NULL,
  tahun_pembangunan INT NOT NULL,
  jumlah_siswa INT NOT NULL,
  kepala_sekolah VARCHAR(255) NOT NULL,
  foto VARCHAR(255) NULLABLE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);

-- Indices
- id (PRIMARY KEY)
- nama_sekolah (untuk search)
```

---

## 🎨 Teknologi Yang Digunakan

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Framework Backend | Laravel | 12.47.0 |
| Database | SQLite | - |
| Frontend Map | Leaflet.js | 1.9.4 |
| Tile Provider | OpenStreetMap | - |
| CSS Framework | Tailwind CSS | 4.1.18 |
| Icons | Font Awesome | - |
| Testing | Pest | 4.3.1 |
| PHP | - | 8.4.14 |

---

## ✅ Testing Status

### Tests Completed
- ✅ Database schema & migrations
- ✅ API endpoint return data correct
- ✅ Map display with 102+ markers
- ✅ Interactive map click-to-fill coordinates
- ✅ Form validation (client & server)
- ✅ File upload & storage
- ✅ Confirmation modal functionality
- ✅ CRUD operations complete
- ✅ Edit form pre-fill data
- ✅ Photo preview functionality

### Report Lengkap
Lihat file `TESTING_REPORT.md` untuk detail testing lengkap.

---

## 🐛 Troubleshooting

### Map menampilkan "0" untuk statistik
**Solusi:** Clear browser cache dan reload halaman. Pastikan API endpoint `/api/schools` accessible.

### File upload tidak tersimpan
**Solusi:** Pastikan sudah menjalankan `php artisan storage:link`

### CORS Error saat akses API
**Solusi:** Tidak perlu - API sudah configure untuk cross-origin requests.

### Database kosong
**Solusi:** Jalankan `php artisan db:seed --class=SchoolSeeder` untuk load 100 data sekolah.

---

## 📞 Support

Jika ada pertanyaan atau issue, silakan:
1. Check file `TESTING_REPORT.md`
2. Review dokumentasi Laravel di https://laravel.com/docs/12
3. Check dokumentasi Leaflet.js di https://leafletjs.com/

---

## 📄 License

Proyek ini menggunakan Laravel Framework yang dilisensikan di bawah MIT License.

---

**Status:** Production Ready ✅  
**Last Updated:** January 19, 2026  
**Maintainer:** GitHub Copilot
