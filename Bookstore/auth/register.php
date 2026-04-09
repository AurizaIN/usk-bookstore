<?php
session_start();
include '../includes/koneksi.php';

// DEBUG (hapus nanti kalau sudah aman)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kalau sudah login → redirect
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/dashboard_admin.php");
    } else {
        header("Location: ../dashboard/dashboard_user.php");
    }
    exit;
}

if (isset($_POST['register'])) {

    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = 'user';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Semua field wajib diisi!";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    }
    elseif ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } 
    elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } 
    else {

        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        
        if (mysqli_num_rows($check) > 0) {
            $error = "Email sudah terdaftar!";
        } 
        else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_query($conn, "
                INSERT INTO users (name, email, password, role)
                VALUES ('$name', '$email', '$hashed', '$role')
            ");

            if ($insert) {
                header("Location: login.php?success=1");
                exit;
            } else {
                $error = "Gagal menyimpan data!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Bookstore</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 🔥 SAMA PERSIS KAYAK LOGIN -->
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

            <!-- 🔥 KEMBALI KE LOGIN -->
            <div class="mb-3">
                <a href="login.php" class="btn btn-sm btn-primary">
                    ← Kembali ke Login
                </a>
            </div>

            <div class="card shadow-lg">

                <!-- HEADER -->
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">📝 Registrasi</h3>
                </div>

                <!-- BODY -->
                <div class="card-body">

                    <!-- ERROR -->
                    <?php if (isset($error)) { ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="register" class="btn btn-success btn-lg">
                                📝 Daftar
                            </button>
                        </div>

                    </form>
                </div>

                <!-- FOOTER -->
                <div class="card-footer text-center text-muted">
                    <small>
                        Sudah punya akun?
                        <a href="login.php">Login di sini</a>
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html> 