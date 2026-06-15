# Sistem Informasi Geografis Perancangan Sistem Keamanan Data Pemetaan Berbasis Web

Sistem Informasi Geografis (GIS) untuk monitoring keamanan dan pemetaan data patroli secara real-time dengan fitur geofencing dan manajemen zona keamanan.

## Fitur Utama

- **Real-time GPS Tracking** - Pelacakan lokasi petugas keamanan secara live
- **Security Zone Management** - Manajemen zona keamanan (Aman, Waspada, Bahaya)
- **Geofencing System** - Deteksi otomatis saat petugas masuk/keluar zona
- **Alert System** - Notifikasi saat memasuki zona waspada atau bahaya
- **Interactive Maps** - Peta interaktif dengan Leaflet dan OpenStreetMap
- **Patrol Reporting** - Sistem laporan aktivitas patroli
- **SOS Emergency** - Tombol darurat untuk situasi genting
- **Responsive Design** - UI modern dan responsif untuk desktop dan mobile

## Persyaratan Sistem

- PHP 7.0 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx)
- Browser modern dengan JavaScript enabled

## Instalasi

### 1. Setup Database

Buka phpMyAdmin atau MySQL client dan jalankan perintah berikut:

```sql
CREATE DATABASE `sig_patroli`;
```

Kemudian import file `setup_database.sql` untuk membuat database lengkap:

```bash
# Via command line
mysql -u root -p < setup_database.sql

# Atau import manual via phpMyAdmin:
# 1. Buka phpMyAdmin
# 2. Klik tab "Import"
# 3. Pilih file setup_database.sql
# 4. Klik "Go"
```

### 2. Konfigurasi Koneksi Database

Edit file `koneksi.php` sesuai dengan konfigurasi database Anda:

```php
$host = "localhost";        // Ganti jika database di server lain
$user = "root";             // Ganti dengan username database Anda
$password = "";             // Ganti dengan password database Anda
$database = "sig_patroli";  // Nama database
```

### 3. Setup User Admin dan Petugas

User admin dan petugas default sudah diinsert melalui `setup_database.sql`. Login credentials:

**Admin:**
- Username: `admin`
- Password: `admin`

**Petugas:**
- Username: `petugas`
- Password: `123`

Untuk menambah user baru, gunakan fitur "Manajemen Petugas" di dashboard admin atau jalankan SQL:

```sql
INSERT INTO users (username, password, nama, role, ttl, nim, area) 
VALUES ('petugas_baru', 'password123', 'Nama Petugas', 'petugas', 'Jakarta, 01-01-1995', 'PET002', 'Area Kerja');
```

### 4. Konfigurasi Zona Keamanan

Zona keamanan default sudah diinsert melalui `setup_database.sql`. Untuk mengubah zona:

**Via SQL:**
```sql
-- Update zona yang sudah ada
UPDATE zona_keamanan 
SET nama = 'Zona Baru', 
    latitude = -6.200000, 
    longitude = 106.816666, 
    radius = 1500,
    status = 'waspada'
WHERE id = 1;

-- Tambah zona baru
INSERT INTO zona_keamanan (nama, status, latitude, longitude, radius, warna, deskripsi)
VALUES ('Zona Tambahan', 'aman', -6.220000, 106.840000, 500, '#2196F3', 'Deskripsi zona');
```

**Via phpMyAdmin:**
1. Buka phpMyAdmin
2. Pilih database "sig patroli"
3. Buka tabel `zona_keamanan`
4. Edit atau tambah data sesuai kebutuhan

### 6. Akses Aplikasi

- **Login Admin**: Buka `http://localhost/GIS%20Patroli/login.php`
  - Username: `admin`
  - Password: `admin123`

- **Login Petugas**: Buka `http://localhost/GIS%20Patroli/login.php`
  - Username: `petugas1`
  - Password: `petugas123`

## Struktur File

```
GIS Patroli/
├── index.php              # Redirect berdasarkan role
├── login.php              # Halaman login
├── logout.php             # Logout
├── koneksi.php            # Koneksi database
├── database.sql           # SQL script untuk setup database
├── dashboard_admin.php     # Dashboard admin
├── dashboard_petugas.php  # Dashboard petugas
├── laporan.php            # Halaman laporan
├── ambil_lokasi.php       # API: Ambil lokasi petugas
├── ambil_zona.php         # API: Ambil zona keamanan
├── kirim_lokasi.php       # API: Kirim lokasi petugas
├── kirim_laporan.php      # API: Kirim laporan
└── sos.php                # API: Kirim SOS
```

## Konfigurasi Manual yang Diperlukan

### 1. Koordinat Lokasi Kantor

Edit file `dashboard_petugas.php` untuk mengubah lokasi kantor default:

```javascript
// Cari baris ini di dashboard_petugas.php (sekitar line 377)
L.marker([-6.245,106.807],{
    // ...
})
```

Ganti koordinat `[-6.245,106.807]` dengan koordinat kantor Anda.

### 2. Pusat Peta Default

Edit file `dashboard_admin.php` dan `dashboard_petugas.php` untuk mengubah pusat peta:

```javascript
// Di dashboard_admin.php (sekitar line 317)
var map = L.map('map').setView([-6.200000,106.816666],13);

// Di dashboard_petugas.php (sekitar line 337)
var map = L.map('map').setView([-6.245,106.807], 16);
```

Ganti koordinat dan zoom level sesuai lokasi Anda.

### 3. Interval Update Lokasi

Edit interval update lokasi di `dashboard_petugas.php`:

```javascript
// Cari baris ini (sekitar line 540)
setInterval(kirimLokasiAuto, 5000); // 5000 = 5 detik
```

Ubah `5000` ke nilai yang diinginkan (dalam milidetik).

### 4. Interval Refresh Admin

Edit interval refresh di `dashboard_admin.php`:

```javascript
// Cari baris ini (sekitar line 390)
setInterval(loadLokasi,5000); // 5000 = 5 detik
```

Ubah `5000` ke nilai yang diinginkan.

## Penggunaan

### Untuk Admin

1. Login sebagai admin
2. Monitor lokasi petugas secara real-time
3. Lihat zona keamanan pada peta
4. View data monitoring petugas
5. Kelola zona keamanan via database

### Untuk Petugas

1. Login sebagai petugas
2. Izinkan akses GPS saat diminta
3. Lokasi akan terkirim otomatis setiap 5 detik
4. Lihat zona keamanan saat ini di header
5. Kirim laporan aktivitas patroli
6. Gunakan tombol SOS untuk darurat
7. Cari lokasi via fitur search

## Troubleshooting

### Lokasi tidak terupdate

- Pastikan GPS enabled di browser
- Izinkan akses lokasi saat diminta
- Cek console browser untuk error JavaScript
- Pastikan koneksi internet aktif

### Zona tidak muncul di peta

- Pastikan tabel `zona_keamanan` sudah dibuat
- Cek data di database via phpMyAdmin
- Refresh halaman dashboard
- Cek console browser untuk error

### Login gagal

- Pastikan user sudah ada di database
- Cek username dan password
- Pastikan kolom role sudah diisi (admin/petugas)

## Security Notes

- Password disimpan dalam plaintext (untuk development)
- Gunakan password hashing untuk production
- Implementasi HTTPS untuk production
- Tambahkan CSRF protection
- Validasi input di semua form

## License

Project ini untuk keperluan pendidikan dan development.

## Support

Untuk pertanyaan atau issue, silakan hubungi developer.
