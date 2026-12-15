<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';

$media = $_GET['media'] ?? '';
$sql = 'SELECT pb.*, p.judul, p.id_pengajuan, u.nama_lengkap AS mahasiswa, pn.nama_lengkap AS penerbit
        FROM publikasi pb
        JOIN pengajuan p ON p.id_pengajuan = pb.id_pengajuan
        JOIN pengguna u ON u.id_pengguna = p.id_pengguna
        JOIN pengguna pn ON pn.id_pengguna = pb.id_penerbit';
if (isset(MEDIA[$media])) {
    $st = $db->prepare($sql . ' WHERE pb.media_publikasi = ? ORDER BY pb.diterbitkan_pada DESC');
    $st->bind_param('s', $media);
    $st->execute();
    $daftar = $st->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $daftar = $db->query($sql . ' ORDER BY pb.diterbitkan_pada DESC')->fetch_all(MYSQLI_ASSOC);
}
$menunggu = statistik($db)['terkirim'];

$judul = 'Publikasi';
$aktif = 'publikasi';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-megaphone"></i> Publikasi</h1>
        <p>Dokumentasi seluruh tautan publikasi prestasi di media resmi program studi.</p>
    </div>
    <?php if ($menunggu): ?>
        <a href="<?= url('media/pengajuan.php?status=terkirim') ?>" class="tombol tombol-utama">
            <i class="bi bi-hourglass-split"></i> <?= $menunggu ?> pengajuan menunggu
        </a>
    <?php endif; ?>
</div>

<section class="kartu">
    <form class="filter" method="get">
        <select name="media" aria-label="Media">
            <option value="">Semua media</option>
            <?php foreach (MEDIA as $k => $l): ?><option value="<?= $k ?>" <?= $media === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
        </select>
        <button class="tombol tombol-utama"><i class="bi bi-funnel"></i> Saring</button>
    </form>

    <div class="tabel-gulir">
        <table class="tabel">
            <thead><tr><th>No</th><th>Prestasi</th><th>Mahasiswa</th><th>Media</th><th>Tautan</th><th>Tanggal</th><th>Petugas</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $i => $pb): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><a href="<?= url('media/detail_pengajuan.php?id=' . $pb['id_pengajuan']) ?>"><?= e($pb['judul']) ?></a></td>
                    <td><?= e($pb['mahasiswa']) ?></td>
                    <td><?= MEDIA[$pb['media_publikasi']] ?></td>
                    <td class="potong"><a href="<?= e($pb['tautan_publikasi']) ?>" target="_blank" rel="noopener noreferrer"><?= e($pb['tautan_publikasi']) ?></a></td>
                    <td><?= tgl($pb['diterbitkan_pada']) ?></td>
                    <td><?= e($pb['penerbit']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$daftar): ?>
                <tr><td colspan="7" class="kosong">Belum ada publikasi.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
