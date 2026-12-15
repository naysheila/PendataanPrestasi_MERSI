<?php
    $host = "localhost";
    $user = "root";
    $pass = "23#juli#2007";
    $db   = "rams";

    $koneksi = mysqli_connect($host, $user, $pass, $db);

    if (!$koneksi) {
        die("Koneksi database gagal.");
    }

    mysqli_set_charset($koneksi, "utf8mb4");
?>