# WebGIS Sekolah Menengah Atas Makassar

Aplikasi WebGIS (Web Geographic Information System) untuk visualisasi dan manajemen data Sekolah Menengah Atas (SMA) di Kota Makassar menggunakan Laravel 12, SQLite, dan Leaflet.js.

## Fitur Aplikasi

- ✅ Peta interaktif dengan Leaflet.js menampilkan lokasi 100+ sekolah SMA
- ✅ CRUD (Create, Read, Update, Delete) data sekolah
- ✅ API REST untuk mengakses data sekolah dalam format JSON
- ✅ Validasi form menggunakan FormRequest
- ✅ Database SQLite dengan struktur yang terorganisir
- ✅ Responsive UI dengan Tailwind CSS
- ✅ Statistik sekolah (total sekolah, total siswa, sekolah negeri/swasta)

## Teknologi yang Digunakan

- **Backend**: Laravel 12.47.0
- **Database**: SQLite
- **ORM**: Eloquent
- **Frontend**: Blade Template
- **CSS**: Tailwind CSS
- **Maps**: Leaflet.js (CDN)
- **Testing**: Pest 4.3.1 + PHPUnit 12.5.4
- **PHP Version**: 8.4.14

## Struktur Database

### Tabel: schools

| Field | Type | Keterangan |
|-------|------|-----------|
| id | Primary Key | ID unik sekolah |
| nama_sekolah | VARCHAR | Nama sekolah |
| alamat | TEXT | Alamat lengkap sekolah |
| latitude | DECIMAL(10,8) | Koordinat latitude |
| longitude | DECIMAL(11,8) | Koordinat longitude |
| tahun_pembangunan | INTEGER | Tahun bangunan sekolah didirikan |
| jumlah_siswa | INTEGER | Jumlah siswa |
| kepala_sekolah | VARCHAR | Nama kepala sekolah |
| created_at | TIMESTAMP | Waktu pembuatan data |
| updated_at | TIMESTAMP | Waktu update data |

## Instalasi & Setup

### 1. Clone/Setup Project

```bash
cd c:\projects\webgis_sekolah
```

### 2. Install Dependencies (jika diperlukan)

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Database sudah dikonfigurasi sebagai SQLite di file `.env`:

```env
DB_CONNECTION=sqlite
```

### 4. Jalankan Migration

```bash
php artisan migrate --force
```

### 5. Jalankan Seeder (100 Data Sekolah)

```bash
php artisan db:seed --class=SchoolSeeder
```

Atau jalankan semua seeder:

```bash
php artisan db:seed
```

### 6. Start Development Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## Penggunaan Aplikasi

### 📍 Halaman Peta Sekolah
- **URL**: `http://localhost:8000/map`
- **Fitur**:
  - Peta interaktif menampilkan lokasi sekolah
  - Marker berwarna berbeda untuk sekolah negeri (ungu) dan swasta (oranye)
  - Popup informasi lengkap saat marker diklik
  - Statistik agregat (total sekolah, siswa, negeri, swasta)

### 📋 Daftar Data Sekolah
- **URL**: `http://localhost:8000/schools`
- **Fitur**:
  - Tabel semua sekolah dengan pagination (15 per halaman)
  - Tombol edit dan hapus untuk setiap sekolah
  - Pencarian dan filter (dapat dikembangkan)

### ➕ Tambah Sekolah Baru
- **URL**: `http://localhost:8000/schools/create`
- **Fitur**:
  - Form input lengkap untuk semua field
  - Validasi real-time (client-side ready)
  - Pesan error yang user-friendly dalam Bahasa Indonesia

### ✏️ Edit Data Sekolah
- **URL**: `http://localhost:8000/schools/{id}/edit`
- **Fitur**:
  - Form pre-filled dengan data sekolah
  - Validasi sama dengan form create

### 🗑️ Hapus Data Sekolah
- Tersedia di halaman daftar sekolah
- Konfirmasi sebelum menghapus

## API Endpoints

### GET /api/schools

Mengembalikan daftar semua sekolah dalam format JSON.

**Response**:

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
      "created_at": "2026-01-19T03:35:20Z",
      "updated_at": "2026-01-19T03:35:20Z"
    }
    // ... 99 sekolah lainnya
  ],
  "count": 100
}
```

## File & Folder Struktur

```
app/
├── Models/
│   └── School.php                    # Model Eloquent untuk sekolah
├── Http/
│   ├── Controllers/
│   │   ├── SchoolController.php       # Controller CRUD
│   │   └── SchoolApiController.php    # Controller API
│   └── Requests/
│       └── StoreSchoolRequest.php     # Form Request & Validasi

database/
├── migrations/
│   └── 2024_01_20_000000_create_schools_table.php  # Migration tabel schools
└── seeders/
    └── SchoolSeeder.php              # Seeder 100 data sekolah

routes/
├── web.php                           # Web routes (CRUD UI)
└── api.php                           # API routes

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php             # Layout utama
│   ├── schools/
│   │   ├── index.blade.php           # Daftar sekolah
│   │   ├── create.blade.php          # Form tambah sekolah
│   │   └── edit.blade.php            # Form edit sekolah
│   └── map/
│       └── index.blade.php           # Halaman peta

public/
└── database.sqlite                   # File database SQLite
```

## Validasi Form

Field yang divalidasi di `StoreSchoolRequest`:

- **nama_sekolah**: Required, string, max 255 karakter
- **alamat**: Required, string
- **latitude**: Required, numeric, antara -90 sampai 90
- **longitude**: Required, numeric, antara -180 sampai 180
- **tahun_pembangunan**: Required, integer, min 1900, max tahun sekarang
- **jumlah_siswa**: Required, integer, min 1
- **kepala_sekolah**: Required, string, max 255 karakter

Pesan error ditampilkan dalam Bahasa Indonesia.

## Data Seeder

SchoolSeeder membuat 100 data sekolah dengan karakteristik:

- **Nama Sekolah**: Bervariasi (SMA Negeri 1-15, SMA Swasta Al-Azhar, dll)
- **Alamat**: Jalan-jalan nyata di Makassar
- **Lokasi (Latitude/Longitude)**: Dalam koordinat Kota Makassar (-5.12 ~ -5.20, 119.30 ~ 119.50)
- **Tahun Pembangunan**: 1970 - 2023
- **Jumlah Siswa**: 200 - 1500
- **Kepala Sekolah**: Nama-nama realistis Indonesia

## Testing

### Unit Test (Contoh)

```bash
php artisan test
```

### Manual Testing yang Telah Dilakukan

✅ Migration berhasil membuat tabel schools
✅ Seeder berhasil membuat 100 data sekolah
✅ CRUD operations berfungsi (Create, Read, Update, Delete)
✅ API endpoint `/api/schools` mengembalikan 100 data JSON
✅ Form validation berhasil mendeteksi error
✅ Database schema sesuai dengan requirement

## Browser yang Didukung

- Chrome/Chromium (versi terbaru)
- Firefox (versi terbaru)
- Safari (versi terbaru)
- Edge (versi terbaru)

## Catatan Penting

1. **Database**: File `database/database.sqlite` harus writable
2. **Storage**: Folder `storage/` harus writable
3. **Leaflet.js**: Menggunakan CDN, memerlukan koneksi internet
4. **OpenStreetMap**: Tile layer menggunakan OSM public API (gratis)

## Pengembangan Lebih Lanjut

Aplikasi ini dirancang modular dan siap untuk dikembangkan dengan fitur:

- ✅ Authentication & Authorization (user management)
- ✅ Advanced filtering & search di tabel sekolah
- ✅ Export data ke PDF/Excel
- ✅ Multi-language support (EN/ID)
- ✅ Geofencing & distance calculation
- ✅ Real-time monitoring dengan WebSocket
- ✅ Dashboard dengan statistik detail
- ✅ Import data dari CSV/Excel
- ✅ Performa optimization (caching)
- ✅ API documentation (Swagger/OpenAPI)

## Troubleshooting

### Error: "No table schools"

```bash
php artisan migrate --force
```

### Error: "No data showing"

```bash
php artisan db:seed --class=SchoolSeeder
```

### Server tidak berjalan

```bash
# Clear cache
php artisan config:clear
php artisan cache:clear

# Restart server
php artisan serve
```

## Support & Kontribusi

Untuk pertanyaan atau saran pengembangan, silakan hubungi tim development.

---

**Developed with ❤️ using Laravel 12**

*Last Updated: January 19, 2026*
