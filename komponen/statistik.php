<?php
// Butuh $stat dari fungsi statistik()
$kartu = [
    ['total', 'Total', 'bi-stack', 'biru', 'Total seluruh pengajuan'],
    ['terkirim', 'Terkirim', 'bi-send', 'kuning', 'Menunggu keputusan Tim Media'],
    ['tolak', 'Tolak', 'bi-x-lg', 'merah', 'Pengajuan ditolak'],
    ['terbit', 'Terbit', 'bi-check-lg', 'hijau', 'Pengajuan telah diterbitkan'],
];
?>
<div class="grid-stat">
    <?php foreach ($kartu as [$kunci, $label, $ikon, $warna, $ket]): ?>
        <div class="stat stat-<?= $warna ?>">
            <span class="stat-ikon"><i class="bi <?= $ikon ?>"></i></span>
            <div>
                <p class="stat-label"><?= $label ?></p>
                <p class="stat-angka"><?= (int) $stat[$kunci] ?></p>
                <p class="stat-ket"><?= $ket ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>
