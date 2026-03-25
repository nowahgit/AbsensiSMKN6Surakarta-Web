<div align="center">
  <img src="public/images/logo-smkn6.png" alt="Logo SMKN 6 Surakarta" width="120">
  <h1>Sistem Absensi Digital SMKN 6 Surakarta</h1>
  <p>Modernized Attendance Management System built with CodeIgniter 4</p>
</div>

## Deskripsi Project
Sistem ini merupakan aplikasi manajemen kehadiran digital yang dirancang khusus untuk **SMK Negeri 6 Surakarta**. Aplikasi ini mengintegrasikan pencatatan kehadiran melalui perangkat fingerprint dengan antarmuka web yang modern dan responsif.

Project ini telah diperbarui dengan sistem desain **Filament-inspired** yang bersih, minimalis, dan profesional, menggantikan tampilan lama untuk memberikan pengalaman pengguna yang lebih baik bagi admin, pengawas, maupun siswa.

## Fitur Utama
- **UI Modern**: Desain baru berbasis "Filament style" dengan font Inter dan palet warna profesional.
- **Audit Terminologi**: Seluruh teks telah disesuaikan sepenuhnya untuk lingkungan SMKN 6 Surakarta.
- **Logika Jadwal Pintar**: Pengisian otomatis waktu absensi sesuai jadwal sekolah (Senin-Kamis 07:00-15:00, Jumat 07:00-14:00).
- **Multi-Role Access**: Mendukung level akses Admin, Pengawas (Guru), dan Siswa.
- **Integrasi IoT**: API terintegrasi untuk sinkronisasi data langsung dari perangkat fingerprint.
- **Laporan Professional**: Ekspor laporan kehadiran dalam format PDF dan Excel.

## Panduan Instalasi
1. Clone repositori ini.
2. Pastikan server lokal (Laragon/XAMPP) sudah berjalan.
3. Buat database baru (contoh: `absensi-smk6`).
4. Sesuaikan konfigurasi database di `app/Config/Database.php`.
5. Jalankan migrasi database:
   ```bash
   php spark migrate
   ```
6. Jalankan seeder untuk data awal:
   ```bash
   php spark db:seed DatabaseSeeder
   ```
7. (Opsional) Jalankan seeder untuk data uji coba (Overseer & Siswa):
   ```bash
   php spark db:seed DemoSeeder
   ```
8. Jalankan aplikasi:
   ```bash
   php spark serve
   ```

## Informasi Akun Uji Coba
| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `12345678` |
| **Pengawas** | `pengawas` | `12345678` |
| **Siswa** | `siswa` | `12345678` |

## Informasi API Fingerprint
- **Endpoint**: `/api/attendance`
- **Method**: `POST`
- **Auth**: Header `Authorization` dengan token dari tabel `iot_devices`.

---
© 2026 SMK Negeri 6 Surakarta
Developed by Enuma Technology x MejaLuar
