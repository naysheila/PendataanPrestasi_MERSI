<?php
require_once __DIR__ . '/../konfigurasi/basis_data.php';

if (empty($_SESSION['id_pengguna'])) {
    pesan('peringatan', 'Silakan masuk terlebih dahulu.');
    alihkan('masuk.php');
}

$pengguna = [
    'id'    => (int) $_SESSION['id_pengguna'],
    'nama'  => $_SESSION['nama'],
    'peran' => $_SESSION['peran'],
    'nim'   => $_SESSION['nim'] ?? null,
];
