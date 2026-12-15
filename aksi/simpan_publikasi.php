<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';
wajib_post();

$id      = (int) ($_POST['id_pengajuan'] ?? 0);
$media   = $_POST['media_publikasi'] ?? '';
$tautan  = trim($_POST['tautan_publikasi'] ?? '');
$tanggal = $_POST['tanggal_publikasi'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');
$kembali = 'media/detail_pengajuan.php?id=' . $id;

$tgl_obj = DateTime::createFromFormat('!Y-m-d', $tanggal);
if (!isset(MEDIA[$media])) {
    pesan('bahaya', 'Pilih media publikasi yang valid.');
    alihkan($kembali);
}
if (!url_valid($tautan)) {
    pesan('bahaya', 'URL publikasi tidak valid. Gunakan alamat yang diawali http:// atau https://.');
    alihkan($kembali);
}
if (!$tgl_obj || $tgl_obj->format('Y-m-d') !== $tanggal || $tanggal > date('Y-m-d')) {
    pesan('bahaya', 'Tanggal publikasi tidak valid atau melewati hari ini.');
    alihkan($kembali);
}
$diterbitkan = $tanggal . ' ' . date('H:i:s');

$db->begin_transaction();
$p = ambil_pengajuan($db, $id, true);
if (!$p || $p['status'] === 'tolak') {
    $db->rollback();
    pesan('peringatan', 'Pengajuan berstatus Tolak tidak dapat dipublikasikan.');
    alihkan($p ? $kembali : 'media/pengajuan.php');
}

$st = $db->prepare('INSERT INTO publikasi (id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi, diterbitkan_pada) VALUES (?, ?, ?, ?, ?)');
$st->bind_param('iisss', $id, $pengguna['id'], $media, $tautan, $diterbitkan);
$st->execute();

// Publikasi pertama mengubah Terkirim menjadi Terbit; tautan berikutnya hanya ditambahkan
if ($p['status'] === 'terkirim') {
    $catatan = $catatan === '' ? null : $catatan;
    $st = $db->prepare("INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan) VALUES (?, ?, 'terbit', ?)");
    $st->bind_param('iis', $id, $pengguna['id'], $catatan);
    $st->execute();

    $st = $db->prepare("UPDATE pengajuan SET status = 'terbit' WHERE id_pengajuan = ?");
    $st->bind_param('i', $id);
    $st->execute();
    $pesan = 'Prestasi berhasil dipublikasikan. Status berubah menjadi Terbit.';
} else {
    $pesan = 'Tautan publikasi tambahan berhasil disimpan.';
}
$db->commit();

pesan('sukses', $pesan);
alihkan($kembali);
