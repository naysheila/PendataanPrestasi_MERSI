<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';

$f = [
    'cari'     => trim($_GET['cari'] ?? ''),
    'kategori' => $_GET['kategori'] ?? '',
    'tingkat'  => $_GET['tingkat'] ?? '',
    'status'   => $_GET['status'] ?? '',
    'dari'     => $_GET['dari'] ?? '',
    'sampai'   => $_GET['sampai'] ?? '',
];

$sql = 'SELECT p.id_pengajuan, p.judul, p.kategori, p.subkategori, p.tingkat_kegiatan, p.tanggal_kegiatan,
               p.status, p.dibuat_pada, u.nama_lengkap, u.nomor_identitas
        FROM pengajuan p JOIN pengguna u ON u.id_pengguna = p.id_pengguna WHERE 1';
$tipe = '';
$param = [];
if ($f['cari'] !== '') {
    $sql .= ' AND (p.judul LIKE ? OR u.nama_lengkap LIKE ? OR u.nomor_identitas LIKE ?)';
    $pola = '%' . $f['cari'] . '%';
    $tipe .= 'sss';
    array_push($param, $pola, $pola, $pola);
}
if (isset(KATEGORI[$f['kategori']])) {
    $sql .= ' AND p.kategori = ?';
    $tipe .= 's';
    $param[] = $f['kategori'];
}
if (isset(TINGKAT[$f['tingkat']])) {
    $sql .= ' AND p.tingkat_kegiatan = ?';
    $tipe .= 's';
    $param[] = $f['tingkat'];
}
if (isset(STATUS[$f['status']])) {
    $sql .= ' AND p.status = ?';
    $tipe .= 's';
    $param[] = $f['status'];
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $f['dari'])) {
    $sql .= ' AND p.tanggal_kegiatan >= ?';
    $tipe .= 's';
    $param[] = $f['dari'];
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $f['sampai'])) {
    $sql .= ' AND p.tanggal_kegiatan <= ?';
    $tipe .= 's';
    $param[] = $f['sampai'];
}
// Terkirim (perlu tindakan) tampil paling atas
$sql .= " ORDER BY p.status = 'terkirim' DESC, p.dibuat_pada DESC";

$st = $db->prepare($sql);
if ($param) {
    $st->bind_param($tipe, ...$param);
}
$st->execute();
$daftar = $st->get_result()->fetch_all(MYSQLI_ASSOC);
$ada_filter = array_filter($f) !== [];

$judul = 'Daftar Pengajuan';
$aktif = 'pengajuan';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-file-earmark-text"></i> Daftar Pengajuan</h1>
        <p>Seluruh pengajuan prestasi mahasiswa. Pengajuan Terkirim ditampilkan paling atas.</p>
    </div>
</div>

<section class="kartu">
    <form class="filter" method="get">
        <input type="search" name="cari" placeholder="Cari judul, nama, atau NIM" value="<?= e($f['cari']) ?>">
        <select name="kategori" aria-label="Kategori">
            <option value="">Semua kategori</option>
            <?php foreach (KATEGORI as $k => $l): ?><option value="<?= $k ?>" <?= $f['kategori'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
        </select>
        <select name="tingkat" aria-label="Tingkat">
            <option value="">Semua tingkat</option>
            <?php foreach (TINGKAT as $k => $l): ?><option value="<?= $k ?>" <?= $f['tingkat'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
        </select>
        <select name="status" aria-label="Status">
            <option value="">Semua status</option>
            <?php foreach (STATUS as $k => $l): ?><option value="<?= $k ?>" <?= $f['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
        </select>
        <label class="label-tanggal">Kegiatan dari <input type="date" name="dari" value="<?= e($f['dari']) ?>"></label>
        <label class="label-tanggal">sampai <input type="date" name="sampai" value="<?= e($f['sampai']) ?>"></label>
        <button class="tombol tombol-utama"><i class="bi bi-funnel"></i> Saring</button>
        <?php if ($ada_filter): ?><a href="<?= url('media/pengajuan.php') ?>" class="tombol tombol-garis">Reset</a><?php endif; ?>
    </form>

    <p class="redup"><?= count($daftar) ?> pengajuan ditemukan.</p>
    <div class="tabel-gulir">
        <table class="tabel">
            <thead><tr><th>No</th><th>Mahasiswa</th><th>Judul Prestasi</th><th>Kategori</th><th>Tingkat</th><th>Tgl Kegiatan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($p['nama_lengkap']) ?><br><small class="redup"><?= e($p['nomor_identitas']) ?></small></td>
                    <td><strong><?= e($p['judul']) ?></strong><br><small class="redup"><?= e($p['subkategori']) ?></small></td>
                    <td><?= lencana_kategori($p['kategori']) ?></td>
                    <td><?= TINGKAT[$p['tingkat_kegiatan']] ?></td>
                    <td><?= tgl($p['tanggal_kegiatan']) ?></td>
                    <td><?= lencana_status($p['status']) ?></td>
                    <td><a class="tombol tombol-utama kecil" href="<?= url('media/detail_pengajuan.php?id=' . $p['id_pengajuan']) ?>">
                        <i class="bi bi-<?= $p['status'] === 'terkirim' ? 'clipboard-check' : 'eye-fill' ?>"></i> <?= $p['status'] === 'terkirim' ? 'Periksa' : 'Lihat' ?></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$daftar): ?>
                <tr><td colspan="8" class="kosong">Tidak ada pengajuan yang cocok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
