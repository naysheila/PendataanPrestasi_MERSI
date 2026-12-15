<?php
require_once __DIR__ . '/cek_autentikasi.php';

if ($pengguna['peran'] !== 'mahasiswa') {
    http_response_code(403);
    pesan('bahaya', 'Halaman tersebut khusus mahasiswa.');
    alihkan('index.php');
}
