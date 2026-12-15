<?php
require __DIR__ . '/konfigurasi/basis_data.php';

if (!empty($_SESSION['id_pengguna'])) {
    alihkan('index.php');
}

$isian = ambil_isian();
$galat = $isian['_galat'] ?? [];
$judul = 'Registrasi';
$aktif = 'daftar';
require __DIR__ . '/komponen/kepala.php';

// Menampilkan pesan galat di bawah kolom tertentu
$tampil_galat = fn($k) => isset($galat[$k]) ? '<p class="galat">' . e($galat[$k]) . '</p>' : '';
$kelas_galat  = fn($k) => isset($galat[$k]) ? ' salah' : '';
?>
<div class="kepala-halaman">
    <div>
        <h1>Registrasi</h1>
        <p>Buat akun baru untuk menggunakan RAMS.</p>
    </div>
    <nav class="remah"><i class="bi bi-house-door"></i> / Registrasi</nav>
</div>

<div class="kartu kartu-auth">
    <div class="auth-logo">
        <i class="bi bi-mortarboard-fill"></i>
        <strong>RAMS</strong>
        <small>Recognition and Achievement Management System</small>
    </div>

    <form action="<?= url('proses_daftar.php') ?>" method="post" novalidate data-validasi>
        <?= input_csrf() ?>
        <div class="kolom">
            <label for="nama_lengkap">Nama lengkap</label>
            <div class="grup-input<?= $kelas_galat('nama_lengkap') ?>">
                <i class="bi bi-person"></i>
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150"
                       placeholder="Masukkan nama lengkap Anda" value="<?= e($isian['nama_lengkap'] ?? '') ?>"
                       required autocomplete="name">
            </div>
            <?= $tampil_galat('nama_lengkap') ?>
        </div>
        <div class="kolom">
            <label for="nim">NIM</label>
            <div class="grup-input<?= $kelas_galat('nim') ?>">
                <i class="bi bi-person-vcard"></i>
                <input type="text" id="nim" name="nim" inputmode="numeric" pattern="[0-9]{5,30}" maxlength="30"
                       placeholder="Masukkan NIM Anda" value="<?= e($isian['nim'] ?? '') ?>" required
                       title="NIM hanya berisi angka">
            </div>
            <?= $tampil_galat('nim') ?>
        </div>
        <div class="kolom">
            <label for="surel">Email</label>
            <div class="grup-input<?= $kelas_galat('surel') ?>">
                <i class="bi bi-envelope"></i>
                <input type="email" id="surel" name="surel" maxlength="150" placeholder="Masukkan email Anda"
                       value="<?= e($isian['surel'] ?? '') ?>" required autocomplete="email">
            </div>
            <?= $tampil_galat('surel') ?>
        </div>
        <div class="kolom">
            <label for="kata_sandi">Password</label>
            <div class="grup-input<?= $kelas_galat('kata_sandi') ?>">
                <i class="bi bi-lock"></i>
                <input type="password" id="kata_sandi" name="kata_sandi" minlength="8"
                       placeholder="Minimal 8 karakter" required autocomplete="new-password">
                <button type="button" class="lihat-sandi" data-lihat-sandi aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
            <?= $tampil_galat('kata_sandi') ?>
        </div>
        <div class="kolom">
            <label for="konfirmasi_sandi">Konfirmasi Password</label>
            <div class="grup-input<?= $kelas_galat('konfirmasi_sandi') ?>">
                <i class="bi bi-lock-fill"></i>
                <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" data-cocok="kata_sandi"
                       placeholder="Ulangi password Anda" required autocomplete="new-password">
                <button type="button" class="lihat-sandi" data-lihat-sandi aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
            <?= $tampil_galat('konfirmasi_sandi') ?>
        </div>
        <button type="submit" class="tombol tombol-utama penuh">Daftar</button>
    </form>
    <p class="auth-bawah">Sudah memiliki akun? <a href="<?= url('masuk.php') ?>">Masuk.</a></p>
</div>
<?php require __DIR__ . '/komponen/kaki.php'; ?>
