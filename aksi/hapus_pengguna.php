<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';
wajib_post();

$id = (int) ($_POST['id_pengguna'] ?? 0);
if ($id === $pengguna['id']) {
    pesan('bahaya', 'Anda tidak dapat menghapus akun sendiri.');
    alihkan('media/pengguna.php');
}

// Akun yang sudah memiliki pengajuan/riwayat/publikasi ditolak oleh FOREIGN KEY
$st = $db->prepare('DELETE FROM pengguna WHERE id_pengguna = ?');
$st->bind_param('i', $id);
try {
    $st->execute();
    pesan($st->affected_rows ? 'sukses' : 'bahaya', $st->affected_rows ? 'Akun berhasil dihapus.' : 'Akun tidak ditemukan.');
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() !== 1451) {
        throw $e;
    }
    pesan('bahaya', 'Akun ini sudah memiliki data pengajuan atau riwayat sehingga tidak dapat dihapus.');
}
alihkan('media/pengguna.php');
