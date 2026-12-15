<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

$data  = ambil_isian();
$galat = $data['_galat'] ?? [];
$aksi  = url('aksi/simpan_pengajuan.php');
$tombol = 'Kirim Pengajuan';

$judul = 'Pengajuan Baru';
$aktif = 'tambah';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-file-earmark-plus"></i> Pengajuan Baru</h1>
        <p>Ajukan prestasi atau pencapaian yang telah Anda raih untuk diverifikasi dan dicatat dalam sistem RAMS.</p>
    </div>
    <nav class="remah"><a href="<?= url('mahasiswa/dasbor.php') ?>"><i class="bi bi-house-door-fill"></i> Beranda</a> <i class="bi bi-chevron-right"></i> <span>Pengajuan Baru</span></nav>
</div>
<?php require __DIR__ . '/../komponen/form_pengajuan.php'; ?>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
