<?php
if (!$pengguna) {
    $menu = [
        'masuk' => ['masuk.php', 'bi-box-arrow-in-right', 'Masuk'],
        'daftar' => ['daftar.php', 'bi-person-plus', 'Registrasi'],
    ];
    $label_menu = '';
} elseif ($pengguna['peran'] === 'media') {
    $menu = [
        'dasbor'    => ['media/dasbor.php', 'bi-speedometer2', 'Dashboard'],
        'pengajuan' => ['media/pengajuan.php', 'bi-file-earmark-text', 'Daftar Pengajuan'],
        'publikasi' => ['media/publikasi.php', 'bi-megaphone', 'Publikasi'],
        'pengguna'  => ['media/pengguna.php', 'bi-people', 'Pengguna'],
        'laporan'   => ['media/laporan.php', 'bi-bar-chart-line', 'Rekapitulasi'],
        'profil'    => ['profil.php', 'bi-person', 'Profil'],
    ];
    $label_menu = 'Menu Tim Media';
} else {
    $menu = [
        'dasbor'    => ['mahasiswa/dasbor.php', 'bi-speedometer2', 'Dashboard'],
        'tambah'    => ['mahasiswa/tambah_pengajuan.php', 'bi-file-earmark-plus', 'Pengajuan Baru'],
        'pengajuan' => ['mahasiswa/pengajuan.php', 'bi-file-earmark-text', 'Pengajuan Saya'],
        'profil'    => ['profil.php', 'bi-person', 'Profil'],
    ];
    $label_menu = 'Menu Mahasiswa';
}
?>
<aside class="sidebar" id="sidebar">
    <a class="logo" href="<?= url('index.php') ?>">
        <i class="bi bi-award-fill"></i>
        <span>
            <strong>RAMS</strong>
            <small>Recognition and Achievement Management System</small>
        </span>
    </a>

    <?php if ($pengguna): ?>
        <div class="kotak-pengguna">
            <span class="avatar besar"><i class="bi <?= $pengguna['peran'] === 'media' ? 'bi-people-fill' : 'bi-mortarboard-fill' ?>"></i></span>
            <span>
                <strong><?= $pengguna['peran'] === 'media' ? 'Tim Media' : 'Mahasiswa' ?></strong>
                <small><?= $pengguna['nim'] ? 'NIM ' . e($pengguna['nim']) : '<i class="titik-online"></i> Online' ?></small>
            </span>
        </div>
    <?php endif; ?>

    <nav>
        <?php if ($label_menu): ?><p class="label-menu"><?= $label_menu ?></p><?php endif; ?>
        <?php foreach ($menu as $kunci => [$tautan, $ikon, $label]): ?>
            <a href="<?= url($tautan) ?>" class="<?= $aktif === $kunci ? 'aktif' : '' ?>">
                <i class="bi <?= $ikon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
        <?php if ($pengguna): ?>
            <hr>
            <a href="<?= url('keluar.php') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        <?php endif; ?>
    </nav>
</aside>
