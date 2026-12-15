<?php
require __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_post();

if (($_POST['jenis'] ?? '') === 'nama') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    if ($nama === '' || mb_strlen($nama) > 150) {
        pesan('bahaya', 'Nama lengkap wajib diisi (maksimal 150 karakter).');
        alihkan('profil.php');
    }
    $st = $db->prepare('UPDATE pengguna SET nama_lengkap = ? WHERE id_pengguna = ?');
    $st->bind_param('si', $nama, $pengguna['id']);
    $st->execute();
    $_SESSION['nama'] = $nama;
    pesan('sukses', 'Nama berhasil diperbarui.');
    alihkan('profil.php');
}

$lama  = $_POST['sandi_lama'] ?? '';
$baru  = $_POST['sandi_baru'] ?? '';
$ulang = $_POST['konfirmasi_sandi'] ?? '';

$st = $db->prepare('SELECT kata_sandi FROM pengguna WHERE id_pengguna = ?');
$st->bind_param('i', $pengguna['id']);
$st->execute();
$hash_lama = $st->get_result()->fetch_row()[0] ?? '';

if (!password_verify($lama, (string) $hash_lama)) {
    pesan('bahaya', 'Password lama salah.');
} elseif (strlen($baru) < 8) {
    pesan('bahaya', 'Password baru minimal 8 karakter.');
} elseif ($baru !== $ulang) {
    pesan('bahaya', 'Konfirmasi password baru tidak sama.');
} else {
    $hash = password_hash($baru, PASSWORD_DEFAULT);
    $st = $db->prepare('UPDATE pengguna SET kata_sandi = ? WHERE id_pengguna = ?');
    $st->bind_param('si', $hash, $pengguna['id']);
    $st->execute();
    pesan('sukses', 'Password berhasil diganti.');
}
alihkan('profil.php');
