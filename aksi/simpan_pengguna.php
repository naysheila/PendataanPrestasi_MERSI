<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';
wajib_post();

$nama  = trim($_POST['nama_lengkap'] ?? '');
$nomor = trim($_POST['nomor_identitas'] ?? '');
$surel = strtolower(trim($_POST['surel'] ?? ''));
$sandi = $_POST['kata_sandi'] ?? '';
$ulang = $_POST['konfirmasi_sandi'] ?? '';
$galat = [];

if ($nama === '' || mb_strlen($nama) > 150) {
    $galat[] = 'Nama lengkap wajib diisi (maksimal 150 karakter).';
}
if (mb_strlen($nomor) > 30) {
    $galat[] = 'Nomor identitas maksimal 30 karakter.';
}
if (!filter_var($surel, FILTER_VALIDATE_EMAIL) || strlen($surel) > 150) {
    $galat[] = 'Format email tidak valid.';
}
if (strlen($sandi) < 8) {
    $galat[] = 'Password minimal 8 karakter.';
}
if ($sandi !== $ulang) {
    $galat[] = 'Konfirmasi password tidak sama.';
}

$nomor_cek = $nomor === '' ? null : $nomor; // NULL tidak pernah cocok, jadi NIP kosong tidak dicek
$st = $db->prepare('SELECT nomor_identitas, surel FROM pengguna WHERE surel = ? OR nomor_identitas = ?');
$st->bind_param('ss', $surel, $nomor_cek);
$st->execute();
foreach ($st->get_result() as $ada) {
    if (strtolower($ada['surel']) === $surel) {
        $galat[] = 'Email sudah terdaftar.';
    }
    if ($nomor !== '' && $ada['nomor_identitas'] === $nomor) {
        $galat[] = 'Nomor identitas sudah terdaftar.';
    }
}

if ($galat) {
    simpan_isian(['nama_lengkap' => $nama, 'nomor_identitas' => $nomor, 'surel' => $surel]);
    pesan('bahaya', implode(' ', $galat));
    alihkan('media/pengguna.php');
}

$hash  = password_hash($sandi, PASSWORD_DEFAULT);
$nomor = $nomor === '' ? null : $nomor;
$st = $db->prepare("INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, ?, ?, ?, 'media')");
$st->bind_param('ssss', $nama, $nomor, $surel, $hash);
$st->execute();

pesan('sukses', 'Akun Tim Media untuk ' . $nama . ' berhasil dibuat.');
alihkan('media/pengguna.php');
