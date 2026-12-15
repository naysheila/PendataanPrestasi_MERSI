
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AdminLTE</title>

    <!-- Font -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="css/adminlte.css">
</head>

<body class="register-page bg-body-secondary">

<main class="register-box">
    <div class="card card-outline card-primary">

        <!-- Header -->
        <div class="card-header text-center">
            <h2 class="mb-0"><b>REGISTER</b></h2>
        </div>

        <!-- Registration Form -->
        <div class="card-body register-card-body">
            <p class="register-box-msg">Register a new membership</p>

            <!-- Alert -->
            <?php if (isset($_GET["status"])) { ?>

              <div class="alert alert-danger">

                  <?php
                  if ($_GET["status"] == "duplicate") {
                      echo "Email sudah terdaftar.";
                  } elseif ($_GET["status"] == "invalid") {
                      echo "Data registrasi tidak valid.";
                  } elseif ($_GET["status"] == "failed") {
                      echo "Registrasi gagal.";
                  }
                  ?>
              </div>
          <?php } ?>

            <form action="proses_register.php" method="post">

                <!-- Full Name -->
                <div class="input-group mb-1">
                    <div class="form-floating">
                        <input type="text" name="fullname" id="fullname"
                               class="form-control" placeholder="Full Name" required>
                        <label for="fullname">Full Name</label>
                    </div>
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                </div>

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

                <div class="row align-items-center">
                   <div class="col-4 d-grid">
                        <button type="submit" class="btn btn-primary">
                            Register
                        </button>
                    </div>
                                <!-- Login Link -->
                    <div class="col-4 d-grid">
                        <a href="login.php">Login</a>
                    </div>

                </div>  
            </form>


        </div>
    </div>
</main>

</body>
</html>
