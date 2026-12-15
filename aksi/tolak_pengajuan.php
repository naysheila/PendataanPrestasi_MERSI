<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';
wajib_post();

$id      = (int) ($_POST['id_pengajuan'] ?? 0);
$catatan = trim($_POST['catatan'] ?? '');
$kembali = 'media/detail_pengajuan.php?id=' . $id;

if ($catatan === '') {
    pesan('bahaya', 'Alasan penolakan wajib diisi.');
    alihkan($kembali);
}

$db->begin_transaction();
$p = ambil_pengajuan($db, $id, true);
if (!$p || $p['status'] !== 'terkirim') {
    $db->rollback();
    pesan('peringatan', 'Hanya pengajuan berstatus Terkirim yang dapat ditolak.');
    alihkan($p ? $kembali : 'media/pengajuan.php');
}

$st = $db->prepare("INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan) VALUES (?, ?, 'tolak', ?)");
$st->bind_param('iis', $id, $pengguna['id'], $catatan);
$st->execute();

$st = $db->prepare("UPDATE pengajuan SET status = 'tolak' WHERE id_pengajuan = ?");
$st->bind_param('i', $id);
$st->execute();
$db->commit();

pesan('sukses', 'Pengajuan ditolak dan alasan telah dicatat.');
alihkan($kembali);
