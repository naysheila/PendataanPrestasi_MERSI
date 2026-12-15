
<?php
session_start();
require_once "koneksi.php";

// Memastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit;
}

// 1. Mengambil data dari form login
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// 2. Mencari pengguna berdasarkan email
$sql = "SELECT * FROM users WHERE email = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);

// 3. Memeriksa email dan password
if ($user && password_verify($password, $user["password"])) {

    // Memperbarui session ID
    session_regenerate_id(true);

    // 4. Membuat session
    $_SESSION["login"] = true;
    $_SESSION["id"] = $user["id"];
    $_SESSION["fullname"] = $user["fullname"];
    $_SESSION["email"] = $user["email"];

    // 5. Login berhasil
    header("Location: dashboard.php");
    exit;

} else {

    // Login gagal
    header("Location: login.php?status=failed");
    exit;
}
