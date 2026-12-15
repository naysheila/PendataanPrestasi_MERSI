# RAMS — Recognition and Achievement Management System

Aplikasi web pendataan, pemeriksaan, dan publikasi prestasi mahasiswa.
PHP native (tanpa framework) + MySQL (MySQLi) + sesi PHP. Butuh PHP 7.4 atau lebih baru.

## Cara menjalankan di Laragon

1. Salin folder `rams` ke `C:\laragon\www\`.
2. Jalankan Laragon (Start All).
3. Impor basis data: buka HeidiSQL / phpMyAdmin, jalankan file `basis_data/rams.sql`.
   File ini membuat basis data `rams` beserta 4 tabel dan akun Tim Media.
   (Peringatan: file ini menghapus basis data `rams` lama jika sudah ada.)
4. Buka `http://localhost/rams/` atau `http://rams.test/`.

Jika MySQL Anda memakai kata sandi, ubah `DB_PASS` di `konfigurasi/basis_data.php`.

## Akun bawaan

| Peran     | Email                      | Password     |
|-----------|----------------------------|--------------|
| Tim Media | tim.media@undiksha.ac.id   | Media@2026   |

Segera ganti password lewat menu **Profil** setelah masuk.
Akun mahasiswa dibuat sendiri lewat halaman **Registrasi**.

## Fitur utama

- Registrasi mahasiswa: NIM dan email tidak boleh sama dengan akun lain, ada konfirmasi password
  (dicek di browser dan di server).
- Mahasiswa: dasbor, pengajuan baru (subkategori dinamis), pengajuan saya (cari + filter status),
  detail, ubah/hapus (hanya jika belum diproses), perbaiki & kirim ulang pengajuan yang ditolak, profil.
- Tim Media: dasbor, daftar pengajuan (filter kategori, tingkat, status, tanggal kegiatan),
  pemeriksaan (tolak dengan alasan / publikasi dengan tautan), daftar publikasi,
  kelola pengguna (tambah akun Tim Media), rekapitulasi per kategori, tingkat, dan bulan (bisa dicetak).
- Perubahan status, riwayat, dan publikasi berjalan dalam transaksi basis data dan status dicek ulang saat disimpan.
- Semua kueri memakai prepared statement, password di-hash, dan setiap formulir POST memakai token CSRF.

## Struktur tambahan di luar saran PDF

- `konfigurasi/data_pilihan.php` — daftar kategori, subkategori, tingkat, media (satu sumber untuk formulir dan validasi).
- `konfigurasi/pengajuan.php` — fungsi bersama aturan bisnis pengajuan.
- `pemeriksaan/cek_mahasiswa.php` — pembatas halaman khusus mahasiswa.
- `profil.php`, `aksi/ubah_profil.php`, `aksi/simpan_pengguna.php`, `aksi/hapus_pengguna.php`.
- `komponen/statistik.php`, `komponen/form_pengajuan.php`, `komponen/info_pengajuan.php`.
- `aset/vendor/` — ikon Bootstrap Icons dan font Plus Jakarta Sans (berjalan tanpa internet).
