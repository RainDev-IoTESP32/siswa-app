# Sistem Manajemen Siswa

Aplikasi web untuk mengelola data siswa berbasis PHP Native dan MySQL.

## Fitur

- Tambah data siswa
- Lihat daftar siswa
- Edit data siswa
- Hapus data siswa
- Validasi input (NIS unik, field wajib)
- Notifikasi sukses setiap aksi

## Teknologi

| Teknologi | Keterangan |
|-----------|------------|
| PHP Native | Backend dan logika aplikasi |
| MySQL | Penyimpanan data |
| mysqli | Koneksi dan query database |
| HTML5 | Struktur halaman |
| CSS3 | Tampilan antarmuka |

## Cara Menjalankan

1. Install XAMPP / Laragon
2. Clone repository ini ke folder `htdocs` atau `www`
3. Buat database `siswa_db` di phpMyAdmin
4. Import file `siswa_db.sql`
5. Akses `http://localhost/siswa-app`

## Struktur Database

```sql
CREATE TABLE siswa (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  nis        VARCHAR(20)  NOT NULL UNIQUE,
  kelas      VARCHAR(20)  NOT NULL,
  alamat     TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```