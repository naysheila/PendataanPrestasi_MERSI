<?php
// Butuh: $p (baris pengajuan dari ambil_pengajuan), $riwayat, $daftar_publikasi
?>
<section class="kartu">
    <div class="judul-kartu antara">
        <span><i class="bi bi-file-earmark-text"></i> <?= e($p['judul']) ?></span>
        <?= lencana_status($p['status']) ?>
    </div>
    <dl class="daftar-detail dua-kolom">
        <dt>Mahasiswa</dt><dd><?= e($p['nama_lengkap']) ?> (<?= e($p['nomor_identitas']) ?>)</dd>
        <dt>Kategori</dt><dd><?= lencana_kategori($p['kategori']) ?> · <?= e($p['subkategori']) ?></dd>
        <dt>Nama kegiatan</dt><dd><?= e($p['nama_kegiatan']) ?></dd>
        <dt>Penyelenggara</dt><dd><?= e($p['penyelenggara']) ?></dd>
        <dt>Tanggal kegiatan</dt><dd><?= tgl($p['tanggal_kegiatan']) ?></dd>
        <dt>Lokasi</dt><dd><?= e($p['lokasi'] ?: '-') ?></dd>
        <dt>Tingkat</dt><dd><?= TINGKAT[$p['tingkat_kegiatan']] ?></dd>
        <dt>Capaian</dt><dd><?= e($p['capaian']) ?></dd>
        <dt>Tautan sertifikat / bukti</dt>
        <dd><?= $p['tautan_bukti'] ? '<a href="' . e($p['tautan_bukti']) . '" target="_blank" rel="noopener noreferrer">' . e($p['tautan_bukti']) . '</a>' : '-' ?></dd>
        <dt>Foto formal mahasiswa</dt>
        <dd><?= !empty($p['tautan_foto_mahasiswa']) ? '<a href="' . e($p['tautan_foto_mahasiswa']) . '" target="_blank" rel="noopener noreferrer">' . e($p['tautan_foto_mahasiswa']) . '</a>' : '-' ?></dd>
        <dt>Dosen pembimbing</dt>
        <dd>
            <?php if (!empty($p['nama_dospem'])): ?>
                <?= e($p['nama_dospem']) ?>
                <?= !empty($p['nip_dospem']) ? ' <span class="redup">(NIP/NIDN: ' . e($p['nip_dospem']) . ')</span>' : '' ?>
            <?php else: ?>
                -
            <?php endif; ?>
        </dd>
        <dt>Foto dosen pembimbing</dt>
        <dd><?= !empty($p['tautan_foto_dospem']) ? '<a href="' . e($p['tautan_foto_dospem']) . '" target="_blank" rel="noopener noreferrer">' . e($p['tautan_foto_dospem']) . '</a>' : '-' ?></dd>
        <dt>Diajukan</dt><dd><?= tgl($p['dibuat_pada'], true) ?></dd>
        <dt>Terakhir diubah</dt><dd><?= tgl($p['diubah_pada'], true) ?></dd>
        <dt class="lebar-penuh">Deskripsi</dt>
        <dd class="lebar-penuh teks-panjang"><?= nl2br(e($p['deskripsi'])) ?></dd>
    </dl>
</section>

<div class="grid-2">
    <section class="kartu">
        <h2 class="judul-kartu"><i class="bi bi-megaphone"></i> Tautan Publikasi</h2>
        <?php if (!$daftar_publikasi): ?>
            <p class="kosong">Belum ada publikasi.</p>
        <?php else: ?>
            <ul class="linimasa">
                <?php foreach ($daftar_publikasi as $pb): ?>
                    <li>
                        <strong><?= MEDIA[$pb['media_publikasi']] ?></strong>
                        <a href="<?= e($pb['tautan_publikasi']) ?>" target="_blank" rel="noopener noreferrer"><?= e($pb['tautan_publikasi']) ?></a>
                        <small><?= tgl($pb['diterbitkan_pada']) ?> · oleh <?= e($pb['penerbit']) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="kartu">
        <h2 class="judul-kartu"><i class="bi bi-clock-history"></i> Riwayat Keputusan</h2>
        <?php if (!$riwayat): ?>
            <p class="kosong">Belum ada keputusan Tim Media.</p>
        <?php else: ?>
            <ul class="linimasa">
                <?php foreach ($riwayat as $r): ?>
                    <li>
                        <?= lencana_status($r['keputusan']) ?>
                        <?php if ($r['catatan']): ?><p class="catatan"><?= nl2br(e($r['catatan'])) ?></p><?php endif; ?>
                        <small><?= tgl($r['diperiksa_pada'], true) ?> · oleh <?= e($r['pemeriksa']) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>