<?php
session_start();
include '../includes/koneksi.php';

// DEBUG (hapus kalau sudah aman)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek apakah sudah login, redirect sesuai role
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/dashboard_admin.php");
    } else {
        header("Location: ../user/dashboard_user.php");
    }
    exit;
}

// PROSES LOGIN
if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password'])) {

            $_SESSION['user'] = $data;

            if ($data['role'] == 'admin') {
                header("Location: ../admin/dashboard_admin.php");
            } else {
                header("Location: ../user/dashboard_user.php");
            }
            exit;

        } else {
            $error = "Email atau password salah!";
        }
    } else {
        $error = "Email atau password salah!";
    }
}

// 🔥 SUCCESS MESSAGE HANDLER
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $success = "Anda telah berhasil logout!";
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = "Registrasi berhasil! Silakan login.";
}

// Role default
$login_role = isset($_GET['role']) ? $_GET['role'] : 'user';

// UI Role
$role_title = ($login_role == 'admin') ? 'Admin' : '';
$role_icon = ($login_role == 'admin') ? '👨‍💼' : '';

// Default fallback
$error = isset($error) ? $error : '';
$success = isset($success) ? $success : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bookstore</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- STYLE -->
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <!-- BACK BUTTON -->
            <div class="mb-3">
                <a href="../index.php" class="btn btn-sm btn-primary">
                    ← Kembali ke Beranda
                </a>
            </div>

            <div class="card shadow-lg">

                <!-- HEADER -->
                <div class="card-header bg-dark text-white text-center">
                    <h3 class="mb-0">
                        🔐 Login <?= $role_title ?>
                    </h3>

                    <?php if ($login_role == 'admin') { ?>
                        <small class="text-light">Masuk sebagai Admin 👨‍💼</small>
                    <?php } ?>
                </div>

                <!-- BODY -->
                <div class="card-body">

                    <!-- ERROR -->
                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger"><?= $error; ?></div>
                    <?php } ?>

                    <!-- SUCCESS -->
                    <?php if (!empty($success)) { ?>
                        <div class="alert alert-success"><?= $success; ?></div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-primary btn-lg">
                                🔐 Login
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <small>
                                <a href="forgot_password.php">Lupa Password?</a>
                            </small>
                        </div>

                    </form>
                </div>

                <!-- FOOTER -->
                <div class="card-footer text-center text-muted">

                    <?php if ($login_role == 'admin') { ?>

                        <small>Demo Admin: admin@bookstore.com / admin123</small><br>
                        <small>
                            <a href="login.php">Login biasa</a> |
                            <a href="register.php">Daftar User Baru</a>
                        </small>

                    <?php } else { ?>

                        <small>
                            <a href="register.php">Belum punya akun? Daftar</a> |
                            <a href="login.php?role=admin">Login sebagai Admin</a>
                        </small>

                    <?php } ?>

                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>