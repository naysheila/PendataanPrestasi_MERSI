<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';

$stat = statistik($db);
$terbaru = $db->query('SELECT p.id_pengajuan, p.judul, p.status, p.dibuat_pada, u.nama_lengkap
                       FROM pengajuan p JOIN pengguna u ON u.id_pengguna = p.id_pengguna
                       ORDER BY p.dibuat_pada DESC, p.id_pengajuan DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);

$judul = 'Dashboard';
$aktif = 'dasbor';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1>Dashboard Tim Media</h1>
        <p>Ringkasan pengajuan prestasi untuk keperluan publikasi media.</p>
    </div>
</div>

<?php require __DIR__ . '/../komponen/statistik.php'; ?>

<section class="kartu">
    <div class="judul-kartu antara">
        <span><i class="bi bi-file-earmark-text"></i> Pengajuan Terbaru</span>
        <a href="<?= url('media/pengajuan.php') ?>" class="tombol tombol-utama kecil"><i class="bi bi-list-ul"></i> Lihat Semua Pengajuan</a>
    </div>
    <div class="tabel-gulir">
        <table class="tabel">
            <thead><tr><th>No.</th><th>Nama Mahasiswa</th><th>Judul Prestasi</th><th>Tanggal Pengajuan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($terbaru as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($p['nama_lengkap']) ?></td>
                    <td><?= e($p['judul']) ?></td>
                    <td><?= tgl($p['dibuat_pada'], true) ?></td>
                    <td><?= lencana_status($p['status']) ?></td>
                    <td><a class="tombol tombol-utama kecil" href="<?= url('media/detail_pengajuan.php?id=' . $p['id_pengajuan']) ?>"><i class="bi bi-eye-fill"></i> Lihat</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$terbaru): ?>
                <tr><td colspan="6" class="kosong">Belum ada pengajuan dari mahasiswa.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
