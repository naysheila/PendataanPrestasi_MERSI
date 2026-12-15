<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';
wajib_post();

$id = (int) ($_POST['id_pengajuan'] ?? 0);

$db->begin_transaction();
$p = ambil_pengajuan($db, $id, true);
if (!$p || (int) $p['id_pengguna'] !== $pengguna['id']) {
    $db->rollback();
    pesan('bahaya', 'Pengajuan tidak ditemukan.');
    alihkan('mahasiswa/pengajuan.php');
}
if (!boleh_dihapus($db, $p)) {
    $db->rollback();
    pesan('peringatan', 'Pengajuan yang sudah memiliki keputusan Tim Media tidak dapat dihapus.');
    alihkan('mahasiswa/detail_pengajuan.php?id=' . $id);
}

$st = $db->prepare('DELETE FROM pengajuan WHERE id_pengajuan = ?');
$st->bind_param('i', $id);
$st->execute();
$db->commit();

pesan('sukses', 'Pengajuan berhasil dihapus.');
alihkan('mahasiswa/pengajuan.php');
