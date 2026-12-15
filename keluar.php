<?php
require __DIR__ . '/konfigurasi/basis_data.php';

$_SESSION = [];
session_destroy();
session_start();
pesan('sukses', 'Anda telah keluar.');
alihkan('masuk.php');
