<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

$stat = statistik($db, $pengguna['id']);

$st = $db->prepare('SELECT id_pengajuan, judul, kategori, status, dibuat_pada FROM pengajuan
                    WHERE id_pengguna = ? ORDER BY dibuat_pada DESC, id_pengajuan DESC LIMIT 5');
$st->bind_param('i', $pengguna['id']);
$st->execute();
$terbaru = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$judul = 'Dashboard';
$aktif = 'dasbor';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div><h1>Dashboard Mahasiswa</h1></div>
</div>

<div class="sambutan">
    <i class="bi bi-mortarboard-fill"></i>
    <div>
        <h2>Selamat Datang, <?= e($pengguna['nama']) ?>!</h2>
        <p>Ini adalah dashboard RAMS (Recognition and Achievement Management System).<br>
           Ajukan pengakuan prestasi dan pantau status pengajuan Anda di sini.</p>
    </div>
</div>

<?php require __DIR__ . '/../komponen/statistik.php'; ?>

<section class="kartu">
    <div class="judul-kartu antara">
        <span><i class="bi bi-file-earmark-text"></i> Pengajuan Terbaru</span>
        <a href="<?= url('mahasiswa/pengajuan.php') ?>" class="tombol tombol-garis kecil">Lihat Semua Pengajuan <i class="bi bi-chevron-right"></i></a>
    </div>
    <div class="tabel-gulir">
        <table class="tabel">
            <thead><tr><th>No.</th><th>Judul Pengajuan</th><th>Jenis Prestasi</th><th>Tanggal Pengajuan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($terbaru as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($p['judul']) ?></td>
                    <td><?= lencana_kategori($p['kategori']) ?></td>
                    <td><?= tgl($p['dibuat_pada']) ?></td>
                    <td><?= lencana_status($p['status']) ?></td>
                    <td><a class="tombol tombol-utama kecil" href="<?= url('mahasiswa/detail_pengajuan.php?id=' . $p['id_pengajuan']) ?>"><i class="bi bi-eye-fill"></i> Lihat</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$terbaru): ?>
                <tr><td colspan="6" class="kosong">Belum ada pengajuan. <a href="<?= url('mahasiswa/tambah_pengajuan.php') ?>">Ajukan prestasi pertama Anda.</a></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
