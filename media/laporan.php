<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';

$dari   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['dari'] ?? '') ? $_GET['dari'] : '';
$sampai = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['sampai'] ?? '') ? $_GET['sampai'] : '';

$sql = "SELECT kategori, tingkat_kegiatan, DATE_FORMAT(tanggal_kegiatan, '%Y-%m') AS periode, status, COUNT(*) AS n
        FROM pengajuan WHERE tanggal_kegiatan >= ? AND tanggal_kegiatan <= ?
        GROUP BY kategori, tingkat_kegiatan, periode, status";
$batas_awal  = $dari ?: '1000-01-01';
$batas_akhir = $sampai ?: '9999-12-31';
$st = $db->prepare($sql);
$st->bind_param('ss', $batas_awal, $batas_akhir);
$st->execute();

// Pivot: [kelompok][nilai][status] = jumlah
$kosong = ['total' => 0, 'terkirim' => 0, 'tolak' => 0, 'terbit' => 0];
$rekap = ['kategori' => [], 'tingkat' => [], 'periode' => []];
$stat = $kosong;
foreach ($st->get_result() as $b) {
    $n = (int) $b['n'];
    foreach (['kategori' => $b['kategori'], 'tingkat' => $b['tingkat_kegiatan'], 'periode' => $b['periode']] as $kelompok => $nilai) {
        $rekap[$kelompok][$nilai] = $rekap[$kelompok][$nilai] ?? $kosong;
        $rekap[$kelompok][$nilai][$b['status']] += $n;
        $rekap[$kelompok][$nilai]['total'] += $n;
    }
    $stat[$b['status']] += $n;
    $stat['total'] += $n;
}
krsort($rekap['periode']);

$nama_bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$fmt = [
    'kategori' => fn($k) => KATEGORI[$k],
    'tingkat'  => fn($k) => TINGKAT[$k],
    'periode'  => fn($k) => $nama_bulan[(int) substr($k, 5, 2)] . ' ' . substr($k, 0, 4),
];
$urutan = ['kategori' => array_keys(KATEGORI), 'tingkat' => array_keys(TINGKAT), 'periode' => array_keys($rekap['periode'])];
$judul_tabel = ['kategori' => 'Rekap per Kategori', 'tingkat' => 'Rekap per Tingkat Kegiatan', 'periode' => 'Rekap per Periode (Bulan Kegiatan)'];

$judul = 'Rekapitulasi';
$aktif = 'laporan';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-bar-chart-line"></i> Rekapitulasi Pengajuan</h1>
        <p>Rekap seluruh pengajuan berdasarkan kategori, tingkat, dan periode tanggal kegiatan
            <?= $dari || $sampai ? '(' . ($dari ? tgl($dari) : 'awal') . ' – ' . ($sampai ? tgl($sampai) : 'sekarang') . ')' : '' ?>.</p>
    </div>
    <button type="button" class="tombol tombol-garis tanpa-cetak" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
</div>

<form class="filter kartu tanpa-cetak" method="get">
    <label class="label-tanggal">Kegiatan dari <input type="date" name="dari" value="<?= e($dari) ?>"></label>
    <label class="label-tanggal">sampai <input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
    <button class="tombol tombol-utama"><i class="bi bi-funnel"></i> Terapkan</button>
    <?php if ($dari || $sampai): ?><a href="<?= url('media/laporan.php') ?>" class="tombol tombol-garis">Reset</a><?php endif; ?>
</form>

<?php require __DIR__ . '/../komponen/statistik.php'; ?>

<?php foreach ($rekap as $kelompok => $baris): ?>
    <section class="kartu">
        <h2 class="judul-kartu garis-kiri"><?= $judul_tabel[$kelompok] ?></h2>
        <div class="tabel-gulir">
            <table class="tabel tabel-angka">
                <thead><tr><th><?= ucfirst($kelompok) ?></th><th>Total</th><th>Terkirim</th><th>Tolak</th><th>Terbit</th></tr></thead>
                <tbody>
                <?php foreach ($urutan[$kelompok] as $k): $r = $baris[$k] ?? $kosong; ?>
                    <tr>
                        <td><?= e($fmt[$kelompok]($k)) ?></td>
                        <td><strong><?= $r['total'] ?></strong></td>
                        <td><?= $r['terkirim'] ?></td>
                        <td><?= $r['tolak'] ?></td>
                        <td><?= $r['terbit'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$urutan[$kelompok]): ?>
                    <tr><td colspan="5" class="kosong">Belum ada data.</td></tr>
                <?php endif; ?>
                </tbody>
                <tfoot><tr><td>Jumlah</td><td><?= $stat['total'] ?></td><td><?= $stat['terkirim'] ?></td><td><?= $stat['tolak'] ?></td><td><?= $stat['terbit'] ?></td></tr></tfoot>
            </table>
        </div>
    </section>
<?php endforeach; ?>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
