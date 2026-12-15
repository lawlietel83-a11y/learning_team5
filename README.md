# E-Learning SMK Negeri 2 Kota Mojokerto (Laravel 13)

Aplikasi web E-Learning berbasis **Laravel 13** (PHP 8.3+) dengan tiga peran pengguna (**Admin**, **Guru**, dan **Murid**), lengkap dengan tema warna dinamis per peran sesuai dokumen rancangan antarmuka.

## Cara Menjalankan di Lokal

1. Ekstrak folder proyek ini ke direktori kerja Anda (misal `C:\laragon\www\elearning-smkn2` atau `~/Projects/elearning-smkn2`).
2. Buka terminal di dalam folder proyek, lalu instal dependensi Composer:
   ```bash
   composer install
   ```
3. Jalankan migrasi database dan isi data contoh (seeder):
   ```bash
   php artisan migrate --seed
   ```
   *(Secara default proyek memakai database SQLite `database/database.sqlite` sehingga langsung jalan tanpa konfigurasi MySQL tambahan. Jika ingin memakai MySQL, ubah pengaturan `DB_*` di file `.env`.)*
4. Buat symbolic link storage untuk unggahan materi & tugas:
   ```bash
   php artisan storage:link
   ```
5. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
6. Buka browser dan akses **`http://127.0.0.1:8000`**.

## Akun Demo

| Peran | Username | Password | Warna Tema |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | Biru (`#1555A5`) |
| **Guru** | `guru` | `guru123` | Hijau (`#16A36A`) |
| **Murid** | `murid` | `murid123` | Ungu (`#7C3AED`) |

Anda juga dapat langsung mengeklik tombol **Admin**, **Guru**, atau **Murid** di bawah tombol **Masuk** pada halaman Login untuk masuk otomatis dengan akun demo.
