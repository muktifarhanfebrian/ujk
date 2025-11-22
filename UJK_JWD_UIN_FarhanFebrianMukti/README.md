# Sistem Role-Based Access Control (RBAC)

Sistem ini telah diimplementasikan untuk mengontrol akses fitur upload artikel berdasarkan role pengguna.

## Fitur Utama

### 🔐 Role-Based Access Control

- **Admin**: Dapat mengakses halaman admin dan fitur upload artikel
- **User**: Hanya dapat melihat konten, tidak dapat upload artikel

### 🚫 Access Control

- User non-admin yang mencoba mengakses halaman admin akan di-redirect ke halaman "Access Denied"
- Halaman admin hanya dapat diakses oleh user dengan role admin
- Fitur upload artikel dilindungi dengan pengecekan role

## Struktur File

```
├── index.php                 # Halaman utama (dapat diakses semua user)
├── config.php               # Konfigurasi database
├── database_setup.sql       # Script setup database
├── includes/
│   ├── auth_helper.php      # Helper functions untuk autentikasi
│   ├── access_denied.php    # Halaman access denied
│   ├── header.php           # Header website
│   └── footer.php           # Footer website
├── auth/
│   ├── login.php            # Halaman login
│   ├── signup.php           # Halaman registrasi
│   └── logout.php           # Logout
└── admin/
    ├── admin.php            # Dashboard admin (hanya untuk admin)
    └── handle_upload.php    # Handler upload artikel (hanya untuk admin)
```

## Setup Database

1. Buat database MySQL dengan nama `db_kreasi_digital`
2. Import file `database_setup.sql` ke database
3. Pastikan konfigurasi database di `config.php` sudah benar

## User Default

### Admin

- **Username**: `admin`
- **Password**: `admin123`
- **Role**: `admin`

### User Biasa

- **Username**: `user1`, `user2`
- **Password**: `user123`
- **Role**: `user`

## Cara Kerja Sistem

### 1. Login Process

- User login dengan username dan password
- Sistem mengecek role dari database
- Redirect berdasarkan role:
  - Admin → `/admin/admin.php`
  - User → `/index.php`

### 2. Access Control

- Setiap halaman admin menggunakan helper function `redirectNonAdminToHome()`
- Jika user non-admin mencoba akses, akan di-redirect ke halaman access denied
- Halaman access denied memberikan informasi role user dan opsi navigasi

### 3. Upload Protection

- File `handle_upload.php` dilindungi dengan pengecekan role admin
- User non-admin tidak dapat upload artikel meskipun mencoba akses langsung ke URL

## Helper Functions

### `isLoggedIn()`

- Mengecek apakah user sudah login

### `isAdmin()`

- Mengecek apakah user memiliki role admin

### `isUser()`

- Mengecek apakah user memiliki role user biasa

### `redirectBasedOnRole()`

- Redirect user berdasarkan role setelah login

### `redirectNonAdminToHome()`

- Redirect user non-admin ke halaman access denied

### `redirectToLogin()`

- Redirect user non-login ke halaman login

## Keamanan

- Session-based authentication
- Password hashing menggunakan `password_hash()` dan `password_verify()`
- Role validation di setiap endpoint admin
- Redirect protection untuk mencegah unauthorized access

## Penggunaan

### Untuk Admin

1. Login dengan akun admin
2. Akses `/admin/admin.php`
3. Upload artikel melalui form yang tersedia

### Untuk User Biasa

1. Login dengan akun user
2. Akan di-redirect ke homepage
3. Tidak dapat mengakses halaman admin

## Troubleshooting

### Error "Access Denied"

- Pastikan user memiliki role admin di database
- Cek session role dengan `var_dump($_SESSION['role'])`

### Database Connection Error

- Pastikan konfigurasi database di `config.php` sudah benar
- Cek apakah service MySQL berjalan

### Session Issues

- Pastikan `session_start()` dipanggil di awal setiap file
- Cek apakah cookies diaktifkan di browser

## Pengembangan Selanjutnya

- Tambahkan role "moderator" untuk approval artikel
- Implementasi audit log untuk tracking aktivitas admin
- Tambahkan fitur manajemen user untuk admin
- Implementasi two-factor authentication untuk admin
