<?php
require __DIR__ . '/konfigurasi/basis_data.php';

if (empty($_SESSION['id_pengguna'])) {
    alihkan('masuk.php');
}
alihkan($_SESSION['peran'] === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php');
