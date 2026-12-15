<?php
require __DIR__ . '/konfigurasi/basis_data.php';
wajib_post();

$nama  = trim($_POST['nama_lengkap'] ?? '');
$nim   = trim($_POST['nim'] ?? '');
$surel = strtolower(trim($_POST['surel'] ?? ''));
$sandi = $_POST['kata_sandi'] ?? '';
$ulang = $_POST['konfirmasi_sandi'] ?? '';
$galat = [];

if ($nama === '' || mb_strlen($nama) > 150) {
    $galat['nama_lengkap'] = 'Nama lengkap wajib diisi (maksimal 150 karakter).';
}
if (!preg_match('/^[0-9]{5,30}$/', $nim)) {
    $galat['nim'] = 'NIM wajib diisi dan hanya berisi angka.';
}
if (!filter_var($surel, FILTER_VALIDATE_EMAIL) || strlen($surel) > 150) {
    $galat['surel'] = 'Format email tidak valid.';
}
if (strlen($sandi) < 8) {
    $galat['kata_sandi'] = 'Password minimal 8 karakter.';
}
if ($sandi !== $ulang) {
    $galat['konfirmasi_sandi'] = 'Konfirmasi password tidak sama dengan password.';
}

// NIM dan email tidak boleh sudah terdaftar
if (!isset($galat['nim']) || !isset($galat['surel'])) {
    $st = $db->prepare('SELECT nomor_identitas, surel FROM pengguna WHERE nomor_identitas = ? OR surel = ?');
    $st->bind_param('ss', $nim, $surel);
    $st->execute();
    foreach ($st->get_result() as $ada) {
        if ($ada['nomor_identitas'] === $nim) {
            $galat['nim'] = 'NIM ini sudah terdaftar. Gunakan NIM lain atau masuk dengan akun Anda.';
        }
        if (strtolower($ada['surel']) === $surel) {
            $galat['surel'] = 'Email ini sudah terdaftar. Gunakan email lain.';
        }
    }
}

if ($galat) {
    simpan_isian(['nama_lengkap' => $nama, 'nim' => $nim, 'surel' => $surel, '_galat' => $galat]);
    pesan('bahaya', 'Registrasi gagal. Periksa kembali isian yang ditandai.');
    alihkan('daftar.php');
}

$hash = password_hash($sandi, PASSWORD_DEFAULT);
// Registrasi publik selalu berperan mahasiswa
$st = $db->prepare("INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, ?, ?, ?, 'mahasiswa')");
$st->bind_param('ssss', $nama, $nim, $surel, $hash);
try {
    $st->execute();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() !== 1062) {
        throw $e;
    }
    // Didaftarkan bersamaan oleh orang lain (indeks UNIQUE tetap menjaga)
    simpan_isian(['nama_lengkap' => $nama, 'nim' => $nim, 'surel' => $surel]);
    pesan('bahaya', 'NIM atau email sudah terdaftar.');
    alihkan('daftar.php');
}

simpan_isian(['surel' => $surel]);
pesan('sukses', 'Registrasi berhasil. Silakan masuk dengan akun Anda.');
alihkan('masuk.php');
