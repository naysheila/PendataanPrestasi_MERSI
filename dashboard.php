
<?php
session_start();

// Memeriksa status login
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | RAMS</title>
    <link rel="stylesheet" href="css/adminlte.css">
</head>

<body class="bg-body-secondary">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                RAMS Dashboard
            </a>

            <form action="logout.php" method="post">
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Dashboard</h4>
            </div>

            <div class="card-body">
                <h3>
                    Welcome,
                    <?= htmlspecialchars($_SESSION["fullname"]) ?>
                </h3>

                <p>Anda berhasil melakukan login.</p>

                <hr>

                <p>
                    User ID:
                    <?= $_SESSION["id"] ?>
                </p>

                <p>
                    Email:
                    <?= htmlspecialchars($_SESSION["email"]) ?>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
