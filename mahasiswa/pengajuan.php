<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

$cari   = trim($_GET['cari'] ?? '');
$status = $_GET['status'] ?? '';

$sql = 'SELECT id_pengajuan, judul, kategori, subkategori, tanggal_kegiatan, status
        FROM pengajuan WHERE id_pengguna = ?';
$tipe = 'i';
$param = [$pengguna['id']];
if ($cari !== '') {
    $sql .= ' AND (judul LIKE ? OR nama_kegiatan LIKE ? OR penyelenggara LIKE ?)';
    $pola = '%' . $cari . '%';
    $tipe .= 'sss';
    array_push($param, $pola, $pola, $pola);
}
if (isset(STATUS[$status])) {
    $sql .= ' AND status = ?';
    $tipe .= 's';
    $param[] = $status;
}
$sql .= ' ORDER BY dibuat_pada DESC, id_pengajuan DESC';

$st = $db->prepare($sql);
$st->bind_param($tipe, ...$param);
$st->execute();
$daftar = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$judul = 'Pengajuan Saya';
$aktif = 'pengajuan';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-file-earmark-text"></i> Pengajuan Saya</h1>
        <p>Daftar pengajuan prestasi yang telah Anda ajukan.</p>
        <nav class="remah"><a href="<?= url('mahasiswa/dasbor.php') ?>"><i class="bi bi-house-door-fill"></i> Beranda</a> <i class="bi bi-chevron-right"></i> <span>Pengajuan Saya</span></nav>
    </div>
    <a href="<?= url('mahasiswa/tambah_pengajuan.php') ?>" class="tombol tombol-utama"><i class="bi bi-plus-lg"></i> Ajukan Prestasi</a>
</div>

<section class="kartu">
    <h2 class="judul-kartu garis-kiri">Daftar Pengajuan Prestasi</h2>

    <form class="filter" method="get">
        <input type="search" name="cari" placeholder="Cari judul, kegiatan, atau penyelenggara" value="<?= e($cari) ?>">
        <select name="status">
            <option value="">Semua status</option>
            <?php foreach (STATUS as $k => $label): ?>
                <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <button class="tombol tombol-utama"><i class="bi bi-search"></i> Cari</button>
        <?php if ($cari !== '' || $status !== ''): ?>
            <a href="<?= url('mahasiswa/pengajuan.php') ?>" class="tombol tombol-garis">Reset</a>
        <?php endif; ?>
    </form>

    <div class="tabel-gulir">
        <table class="tabel">
            <thead><tr><th>No</th><th>Judul Prestasi</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= e($p['judul']) ?></strong><br><small class="redup"><?= e($p['subkategori']) ?></small></td>
                    <td><?= lencana_kategori($p['kategori']) ?></td>
                    <td><?= tgl($p['tanggal_kegiatan']) ?></td>
                    <td><?= lencana_status($p['status']) ?></td>
                    <td><a class="tombol tombol-garis kecil" href="<?= url('mahasiswa/detail_pengajuan.php?id=' . $p['id_pengajuan']) ?>"><i class="bi bi-eye-fill"></i> Detail</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$daftar): ?>
                <tr><td colspan="6" class="kosong">Tidak ada pengajuan yang cocok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
