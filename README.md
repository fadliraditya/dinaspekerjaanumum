# Sistem Data Pegawai - Dinas Pekerjaan Umum

Website sistem manajemen data pegawai untuk Dinas Pekerjaan Umum yang dibangun menggunakan Laravel.

## Fitur

- **CRUD Data Pegawai**: Tambah, lihat, edit, dan hapus data pegawai
- **Field Lengkap**: NIK, Nama, Jabatan, Divisi, Alamat, Telepon, Email, Tanggal Lahir, Jenis Kelamin
- **Validasi Data**: Validasi input untuk memastikan data yang akurat
- **UI Modern**: Interface yang responsif menggunakan Bootstrap 5
- **Database MySQL**: Menggunakan MySQL sebagai database

## Struktur Database

### Tabel `pegawai`
- `id` - Primary Key (Auto Increment)
- `nik` - Nomor Induk Kependudukan (Unique, Max 16 karakter)
- `nama` - Nama Lengkap Pegawai (Required, Max 100 karakter)
- `jabatan` - Jabatan Pegawai (Optional, Max 50 karakter)
- `divisi` - Divisi/Bagian (Optional, Max 50 karakter)
- `alamat` - Alamat Lengkap (Optional)
- `telepon` - Nomor Telepon (Optional, Max 15 karakter)
- `email` - Email Pegawai (Optional, Valid Email)
- `tanggal_lahir` - Tanggal Lahir (Optional, Date)
- `jenis_kelamin` - Jenis Kelamin (Optional, Enum: L/P)
- `created_at` - Timestamp Pembuatan
- `updated_at` - Timestamp Update

## Instalasi

### Prerequisites
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL
- Laragon (untuk Windows)

### Langkah Instalasi

1. **Clone atau Download Project**
   ```bash
   cd C:\laragon\www\tugas2enterprise\dinas-pekerjaan-umum
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Konfigurasi Database**
   - Pastikan MySQL service berjalan di Laragon
   - Database `dinas_pekerjaan_umum` sudah dibuat
   - Konfigurasi database di file `.env`:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=dinas_pekerjaan_umum
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migration**
   ```bash
   php artisan migrate
   ```

6. **Seed Data Sample (Optional)**
   ```bash
   php artisan db:seed --class=PegawaiSeeder
   ```

7. **Jalankan Server**
   ```bash
   php artisan serve
   ```

8. **Akses Website**
   - Buka browser dan akses: `http://localhost:8000`
   - Atau `http://127.0.0.1:8000`

## Penggunaan

### Menu Utama
- **Data Pegawai**: Menampilkan daftar semua pegawai
- **Tambah Pegawai**: Form untuk menambahkan pegawai baru

### Operasi CRUD
1. **Create (Tambah)**: Klik tombol "Tambah Pegawai" dan isi form
2. **Read (Lihat)**: Klik ikon mata untuk melihat detail pegawai
3. **Update (Edit)**: Klik ikon edit untuk mengubah data pegawai
4. **Delete (Hapus)**: Klik ikon trash untuk menghapus data pegawai

### Validasi
- NIK harus unik dan maksimal 16 karakter
- Nama wajib diisi dan maksimal 100 karakter
- Email harus format email yang valid
- Tanggal lahir harus format tanggal yang valid
- Jenis kelamin hanya L (Laki-laki) atau P (Perempuan)

## Struktur Project

```
dinas-pekerjaan-umum/
├── app/
│   ├── Http/Controllers/
│   │   └── PegawaiController.php
│   └── Models/
│       └── Pegawai.php
├── database/
│   ├── migrations/
│   │   └── 2025_10_25_133217_create_pegawai_table.php
│   └── seeders/
│       └── PegawaiSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── pegawai/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── show.blade.php
│           └── edit.blade.php
└── routes/
    └── web.php
```

## Teknologi yang Digunakan

- **Backend**: Laravel 12.x
- **Frontend**: Bootstrap 5, Font Awesome
- **Database**: MySQL 8.0
- **Server**: Laragon (Apache + PHP + MySQL)

## Kontribusi

Untuk pengembangan lebih lanjut, silakan:
1. Fork repository ini
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## Lisensi

Project ini dibuat untuk keperluan pembelajaran dan tugas enterprise.

---

**Dibuat dengan ❤️ menggunakan Laravel**