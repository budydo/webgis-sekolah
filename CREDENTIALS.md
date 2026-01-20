# 🔐 Credentials & Access Information

## Login Credentials

### Super User (Administrator)
```
Email:    admin@webgis.local
Password: password123
Role:     super_user
```

**Permissions:**
- ✅ Login ke aplikasi
- ✅ Akses dashboard
- ✅ View/create/edit/delete sekolah
- ✅ Registrasi pengguna baru
- ✅ Assign roles (super_user/staff)

### Staff (Petugas Biasa)
```
Email:    staff@webgis.local
Password: password123
Role:     staff
```

**Permissions:**
- ✅ Login ke aplikasi
- ✅ Akses dashboard
- ✅ View/create/edit/delete sekolah
- ❌ Tidak bisa registrasi pengguna

---

## URL Access

| Halaman | URL | Akses |
|---------|-----|-------|
| Login | `http://localhost:8000/login` | Public (Guest) |
| Dashboard | `http://localhost:8000/dashboard` | Auth Required |
| Daftar Sekolah | `http://localhost:8000/schools` | Auth Required |
| Peta Sekolah | `http://localhost:8000/map` | Auth Required |
| Registrasi Pengguna | `http://localhost:8000/register` | Super User Only |
| API Sekolah | `http://localhost:8000/api/schools` | Auth Required |

---

## Test Accounts Created

### Automatically Seeded During Migration
```
1. Admin Super User
   - Email: admin@webgis.local
   - Password: password123
   - Role: super_user
   - Created: migration:fresh --seed

2. Staff Biasa
   - Email: staff@webgis.local
   - Password: password123
   - Role: staff
   - Created: migration:fresh --seed
```

---

## How to Create New User

### Method 1: Via Registration Page (Super User Only)
1. Login sebagai `admin@webgis.local`
2. Buka `/register` atau klik "Daftarkan Pengguna" di sidebar
3. Isi form:
   - Nama Lengkap
   - Email
   - Password (min 8 karakter)
   - Konfirmasi Password
   - Role (Super User atau Staff)
4. Klik "Daftarkan Pengguna"

### Method 2: Via Artisan Tinker
```bash
php artisan tinker

# Create Super User
> App\Models\User::factory()->superUser()->create([
    'email' => 'newadmin@webgis.local',
    'password' => bcrypt('password123')
  ])

# Create Staff User
> App\Models\User::factory()->staff()->create([
    'email' => 'newstaff@webgis.local',
    'password' => bcrypt('password123')
  ])
```

### Method 3: Direct Database (Not Recommended)
```bash
# Using sqlite3
sqlite3 database/database.sqlite

INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
  'New User',
  'newuser@webgis.local',
  '$2y$12$...(hashed password)...',
  'staff',
  datetime('now'),
  datetime('now')
);
```

---

## Query Database Users

```bash
php artisan tinker

# View all users
> App\Models\User::all(['id', 'name', 'email', 'role'])

# Find specific user
> App\Models\User::where('email', 'admin@webgis.local')->first()

# Check user role
> $user = App\Models\User::find(1)
> $user->isSuperUser()  // returns true/false
> $user->isStaff()      // returns true/false
```

---

## Password Reset/Change

### Change via Tinker
```bash
php artisan tinker

# Update password
> $user = App\Models\User::find(1)
> $user->update(['password' => bcrypt('newpassword123')])
> $user->save()
```

### Verify Password
```bash
php artisan tinker

> use Illuminate\Support\Facades\Hash
> Hash::check('password123', App\Models\User::find(1)->password)  // returns true/false
```

---

## Admin/Super User Functions

### Register New Staff
1. Login sebagai super user
2. Go to `/register`
3. Fill form dengan info staff baru
4. Role: pilih "Staff"
5. Submit → User tercipta

### Register New Super User
1. Login sebagai super user
2. Go to `/register`
3. Fill form dengan info super user baru
4. Role: pilih "Super User"
5. Submit → New super user tercipta

### View All Users (via Dashboard)
```
Currently no user management page
Use: php artisan tinker + App\Models\User::all()
```

---

## Security Notes

⚠️ **Important:**
- Jangan share credentials dengan orang lain
- Change default passwords segera setelah setup
- Gunakan strong password (min 8 chars)
- Passwords di-hash dengan bcrypt, tidak bisa di-recover
- Jika lupa password, gunakan Tinker untuk reset
- Keep `.env` file secure, jangan push ke git

---

## Testing Credentials

Untuk automated tests, Users di-create dynamically:
```php
User::factory()->superUser()->create([...])
User::factory()->staff()->create([...])
```

12 test cases passed dengan:
- ✅ Login test
- ✅ Registration test
- ✅ Access control test
- ✅ Validation test
- ✅ Session test

---

## Account Troubleshooting

### Lupa Password
```bash
# Reset password via Tinker
php artisan tinker
> App\Models\User::where('email', 'admin@webgis.local')
    ->update(['password' => bcrypt('newpassword123')])
```

### Akses Ditolak ke Register
```
Hanya super_user yang bisa register
Staff akan di-redirect ke dashboard dengan error message
```

### Login Gagal
```
Check:
1. Email correct?
2. Password correct?
3. Database migration run?
4. User exist di database?

Debug:
php artisan tinker
> App\Models\User::where('email', 'admin@webgis.local')->exists()
```

### Session Timeout
```
Default session timeout: sesuai .env SESSION_LIFETIME
Biasanya 120 menit
Klik logout untuk clear session
```

---

## Credential Security Best Practices

✅ DO:
- Change default passwords
- Use strong passwords
- Keep credentials in .env
- Regenerate app key
- Use HTTPS in production
- Update dependencies regularly

❌ DON'T:
- Share credentials via email/chat
- Hardcode credentials di code
- Use same password everywhere
- Keep default passwords
- Push .env to git
- Share API keys

---

*Credentials Document - 20 Jan 2026*
