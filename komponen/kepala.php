<?php
// Variabel yang bisa diisi halaman sebelum memanggil file ini: $judul, $aktif, $pengguna
$judul    = $judul ?? 'RAMS';
$aktif    = $aktif ?? '';
$pengguna = $pengguna ?? null;
$pesan    = ambil_pesan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> · RAMS</title>
    <link rel="stylesheet" href="<?= url('aset/vendor/font/font.css') ?>">
    <link rel="stylesheet" href="<?= url('aset/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= url('aset/css/gaya.css') ?>">
</head>
<body>
<div class="tata-letak">
    <?php require __DIR__ . '/navigasi.php'; ?>
    <div class="latar-gelap" data-tutup-sidebar></div>

    <div class="isi">
        <header class="topbar">
            <button type="button" class="tombol-menu" data-buka-sidebar aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="topbar-merek">RAMS</span>
            <span class="topbar-sub">Recognition and Achievement Management System</span>

            <?php if ($pengguna): ?>
                <details class="menu-akun">
                    <summary>
                        <span class="avatar"><i class="bi <?= $pengguna['peran'] === 'media' ? 'bi-people-fill' : 'bi-mortarboard-fill' ?>"></i></span>
                        <span class="nama-akun"><?= e($pengguna['nama']) ?></span>
                        <i class="bi bi-chevron-down kecil"></i>
                    </summary>
                    <div class="menu-akun-isi">
                        <a href="<?= url('profil.php') ?>"><i class="bi bi-person"></i> Profil</a>
                        <a href="<?= url('keluar.php') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                    </div>
                </details>
            <?php endif; ?>
        </header>

        <main class="konten">
            <?php if ($pesan): ?>
                <div class="alert alert-<?= e($pesan['jenis']) ?>" role="alert">
                    <?= e($pesan['isi']) ?>
                    <button type="button" class="alert-tutup" aria-label="Tutup" data-tutup-alert>&times;</button>
                </div>
            <?php endif; ?>
