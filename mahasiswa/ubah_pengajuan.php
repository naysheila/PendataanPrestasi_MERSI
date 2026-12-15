<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

$id = (int) ($_GET['id'] ?? 0);
$p  = ambil_pengajuan($db, $id);

if (!$p || (int) $p['id_pengguna'] !== $pengguna['id']) {
    pesan('bahaya', 'Pengajuan tidak ditemukan.');
    alihkan('mahasiswa/pengajuan.php');
}
if (!boleh_diubah($db, $p)) {
    pesan('peringatan', 'Pengajuan ini tidak dapat diubah karena sudah diproses Tim Media.');
    alihkan('mahasiswa/detail_pengajuan.php?id=' . $id);
}

$isian  = ambil_isian();
$data   = $isian ?: $p;
$galat  = $isian['_galat'] ?? [];
$aksi   = url('aksi/ubah_pengajuan.php');
$id_pengajuan = $id;
$perbaikan = $p['status'] === 'tolak';
$tombol = $perbaikan ? 'Perbaiki & Kirim Ulang' : 'Simpan Perubahan';
$riwayat = $perbaikan ? riwayat_pengajuan($db, $id) : [];

$judul = 'Ubah Pengajuan';
$aktif = 'pengajuan';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-pencil-square"></i> <?= $perbaikan ? 'Perbaiki Pengajuan' : 'Ubah Pengajuan' ?></h1>
        <p><?= $perbaikan ? 'Perbaiki data sesuai alasan penolakan, lalu kirim ulang.' : 'Ubah data pengajuan yang belum diproses Tim Media.' ?></p>
    </div>
    <nav class="remah"><a href="<?= url('mahasiswa/pengajuan.php') ?>">Pengajuan Saya</a> <i class="bi bi-chevron-right"></i> <span>Ubah</span></nav>
</div>

<?php if ($perbaikan && $riwayat): ?>
    <div class="alert alert-bahaya">
        <strong>Alasan penolakan:</strong> <?= nl2br(e($riwayat[0]['catatan'])) ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../komponen/form_pengajuan.php'; ?>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
