<?php
    include "koneksi.php";

    // Memastikan data dikirim melalui form
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: register.php");
        exit;
    }

    // 1. Mengambil data dari form
    $fullname = trim($_POST["fullname"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // 2. Validasi data
    if ($fullname == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 6) {

        header("Location: register.php?status=invalid");
        exit;
    }

    // 3. Memeriksa apakah email sudah terdaftar
    $sql = "SELECT id FROM users WHERE email = ?";

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    $jumlah = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($jumlah > 0) {
        header("Location: register.php?status=duplicate");
        exit;
    }

    // 4. Mengamankan password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 5. Menyimpan data ke database
    $sql = "INSERT INTO users (fullname, email, password)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sss", $fullname, $email, $password_hash
    );

    // 6. Memeriksa hasil penyimpanan
    try {
        mysqli_stmt_execute($stmt);
        header("Location: login.php?registered=1");
    } catch (mysqli_sql_exception $e) {
        header("Location: register.php?status=failed");
    }

    exit;

?>