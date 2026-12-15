<?php
require_once __DIR__ . '/cek_autentikasi.php';

if ($pengguna['peran'] !== 'media') {
    http_response_code(403);
    pesan('bahaya', 'Halaman tersebut khusus Tim Media.');
    alihkan('index.php');
}
