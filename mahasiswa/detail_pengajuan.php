<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

$id = (int) ($_GET['id'] ?? 0);
$p  = ambil_pengajuan($db, $id);

// Mahasiswa hanya boleh melihat pengajuan miliknya
if (!$p || (int) $p['id_pengguna'] !== $pengguna['id']) {
    pesan('bahaya', 'Pengajuan tidak ditemukan.');
    alihkan('mahasiswa/pengajuan.php');
}

$riwayat          = riwayat_pengajuan($db, $id);
$daftar_publikasi = publikasi_pengajuan($db, $id);
$bisa_ubah        = boleh_diubah($db, $p);
$bisa_hapus       = boleh_dihapus($db, $p);

$judul = 'Detail Pengajuan';
$aktif = 'pengajuan';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-file-earmark-text"></i> Detail Pengajuan</h1>
        <nav class="remah"><a href="<?= url('mahasiswa/pengajuan.php') ?>">Pengajuan Saya</a> <i class="bi bi-chevron-right"></i> <span>Detail</span></nav>
    </div>
    <div class="grup-tombol">
        <?php if ($bisa_ubah): ?>
            <a href="<?= url('mahasiswa/ubah_pengajuan.php?id=' . $id) ?>" class="tombol tombol-utama">
                <i class="bi bi-pencil-square"></i> <?= $p['status'] === 'tolak' ? 'Perbaiki &amp; Kirim Ulang' : 'Ubah' ?>
            </a>
        <?php endif; ?>
        <?php if ($bisa_hapus): ?>
            <form action="<?= url('aksi/hapus_pengajuan.php') ?>" method="post" data-konfirmasi="Hapus pengajuan ini? Tindakan ini tidak dapat dibatalkan.">
                <?= input_csrf() ?>
                <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
                <button class="tombol tombol-bahaya"><i class="bi bi-trash"></i> Hapus</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($p['status'] === 'tolak' && $riwayat): ?>
    <div class="alert alert-bahaya"><strong>Pengajuan ditolak.</strong> Alasan: <?= nl2br(e($riwayat[0]['catatan'])) ?></div>
<?php elseif ($p['status'] === 'terkirim'): ?>
    <div class="alert alert-info">Pengajuan sedang menunggu pemeriksaan Tim Media.</div>
<?php endif; ?>

<?php require __DIR__ . '/../komponen/info_pengajuan.php'; ?>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
