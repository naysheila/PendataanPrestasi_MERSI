<?php
require __DIR__ . '/konfigurasi/basis_data.php';

if (!empty($_SESSION['id_pengguna'])) {
    alihkan('index.php');
}

$isian = ambil_isian();
$judul = 'Masuk';
$aktif = 'masuk';
require __DIR__ . '/komponen/kepala.php';
?>
<div class="kartu kartu-auth">
    <div class="auth-logo">
        <i class="bi bi-award-fill"></i>
        <strong>RAMS</strong>
        <small>Recognition and Achievement Management System</small>
    </div>
    <h1 class="auth-judul">Masuk</h1>
    <p class="auth-sub">Silakan masuk ke akun RAMS Anda</p>

    <form action="<?= url('autentikasi.php') ?>" method="post" novalidate data-validasi>
        <?= input_csrf() ?>
        <div class="kolom">
            <label for="surel">Email</label>
            <div class="grup-input">
                <i class="bi bi-envelope"></i>
                <input type="email" id="surel" name="surel" placeholder="Masukkan email Anda"
                       value="<?= e($isian['surel'] ?? '') ?>" required autofocus autocomplete="email">
            </div>
        </div>
        <div class="kolom">
            <label for="kata_sandi">Password</label>
            <div class="grup-input">
                <i class="bi bi-lock"></i>
                <input type="password" id="kata_sandi" name="kata_sandi" placeholder="Masukkan password Anda"
                       required autocomplete="current-password">
                <button type="button" class="lihat-sandi" data-lihat-sandi aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
        </div>
        <button type="submit" class="tombol tombol-utama penuh">Masuk</button>
    </form>
    <p class="auth-bawah">Belum memiliki akun? <a href="<?= url('daftar.php') ?>">Daftar.</a></p>
</div>
<?php require __DIR__ . '/komponen/kaki.php'; ?>
