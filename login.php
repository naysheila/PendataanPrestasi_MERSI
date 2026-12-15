
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Font -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="css/adminlte.css">
</head>

<body class="login-page bg-body-secondary">

<main class="login-box">
    <div class="card card-outline card-primary">

        <!-- Header -->
        <div class="card-header text-center">
                <h2 class="mb-0"><b>LOGIN</b></h2>
        </div>

        <!-- Login Form -->
        <div class="card-body login-card-body">
            <p class="login-box-msg">Sign in to start your session</p>

            <?php if (($_GET["status"] ?? "") == "failed") { ?>

                <div class="alert alert-danger">
                    Email atau password salah.
                </div>

            <?php } ?>

            <?php if (isset($_GET["registered"])) { ?>

                <div class="alert alert-success">
                    Registrasi berhasil. Silakan login.
                </div>

            <?php } ?>

            <form action="auth.php" method="post">

                <!-- Email -->
                <div class="input-group mb-1">
                    <div class="form-floating">
                        <input type="email" name="email" id="email"
                               class="form-control" placeholder="Email" required>
                        <label for="email">Email</label>
                    </div>
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                </div>

                <!-- Password -->
                <div class="input-group mb-1">
                    <div class="form-floating">
                        <input type="password" name="password" id="password"
                               class="form-control" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                </div>

                <!-- Sign In -->
                <div class="row align-items-center">
                    <!-- <div class="col-8">
                        <div class="form-check">
                            <input type="checkbox" name="remember"
                                   class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Remember Me
                            </label>
                        </div>
                    </div> -->
                    <div class="col-8">
                        <a href="register.php">Register a new membership</a>
                    </div>

                    <div class="col-4 d-grid">
                        <button type="submit" class="btn btn-primary">
                            Sign In
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</main>

</body>
</html>
