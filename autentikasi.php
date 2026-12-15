<?php
require __DIR__ . '/konfigurasi/basis_data.php';
wajib_post();

$surel = strtolower(trim($_POST['surel'] ?? ''));
$sandi = $_POST['kata_sandi'] ?? '';

if ($surel === '' || $sandi === '') {
    simpan_isian(['surel' => $surel]);
    pesan('bahaya', 'Email dan password wajib diisi.');
    alihkan('masuk.php');
}

$st = $db->prepare('SELECT id_pengguna, nama_lengkap, nomor_identitas, kata_sandi, peran FROM pengguna WHERE surel = ?');
$st->bind_param('s', $surel);
$st->execute();
$akun = $st->get_result()->fetch_assoc();

if (!$akun || !password_verify($sandi, $akun['kata_sandi'])) {
    simpan_isian(['surel' => $surel]);
    pesan('bahaya', 'Email atau password salah.');
    alihkan('masuk.php');
}

session_regenerate_id(true);
$_SESSION['id_pengguna'] = (int) $akun['id_pengguna'];
$_SESSION['nama']        = $akun['nama_lengkap'];
$_SESSION['peran']       = $akun['peran'];
$_SESSION['nim']         = $akun['nomor_identitas'];

pesan('sukses', 'Selamat datang, ' . $akun['nama_lengkap'] . '!');
alihkan('index.php');
