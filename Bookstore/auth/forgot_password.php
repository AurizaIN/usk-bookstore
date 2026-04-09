<?php
session_start();
include '../includes/koneksi.php';

// Clear session jika ada parameter reset
if (isset($_GET['reset'])) {
    unset($_SESSION['reset_email']);
}

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/dashboard_admin.php");
    } else {
        header("Location: ../user/dashboard_user.php");
    }
    exit;
}

$error = '';
$success = '';
$step = 1; // Step 1: Masukkan email, Step 2: Masukkan password baru

if (isset($_POST['reset_password'])) {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Step 1: Verifikasi email
    if (empty($new_password)) {
        $query = mysqli_query($conn, "SELECT id, email FROM users WHERE email='$email'");
        if (mysqli_num_rows($query) > 0) {
            $step = 2;
            $_SESSION['reset_email'] = $email;
            $success = "Email ditemukan! Silakan masukkan password baru Anda.";
        } else {
            $error = "Email tidak ditemukan di sistem kami!";
        }
    } else {
        // Step 2: Update password baru
        if (empty($new_password) || empty($confirm_password)) {
            $error = "Password dan konfirmasi password harus diisi!";
        } elseif (strlen($new_password) < 6) {
            $error = "Password minimal 6 karakter!";
        } elseif ($new_password !== $confirm_password) {
            $error = "Password tidak cocok!";
        } else {
            $email = $_SESSION['reset_email'] ?? '';
            if (!empty($email)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET password='$hashed_password' WHERE email='$email'";
                
                if (mysqli_query($conn, $update_query)) {
                    unset($_SESSION['reset_email']);
                    $success = "Password Anda berhasil diubah! Silakan login dengan password baru.";
                    $step = 1;
                    $email = '';
                } else {
                    $error = "Gagal mengubah password. Silakan coba lagi.";
                }
            }
        }
    }
}

// Tentukan step saat halaman load
if (isset($_SESSION['reset_email'])) {
    $step = 2;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white text-center">
                    <h3 class="mb-0">🔑 Lupa Password</h3>
                    <small class="text-light">Atur Ulang Password Anda</small>
                </div>
                <div class="card-body">
                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>

                    <?php if (!empty($success) && $step == 2) { ?>
                        <div class="alert alert-info">
                            <?= $success; ?>
                        </div>
                    <?php } ?>

                    <?php if (!empty($success) && $step == 1) { ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>

                    <form method="POST">
                        <?php if ($step == 1) { ?>
                            <!-- Step 1: Input Email -->
                            <p class="text-muted">Masukkan email terdaftar Anda untuk mengatur ulang password.</p>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="reset_password" class="btn btn-primary btn-lg">Cari Email</button>
                                <a href="login.php" class="btn btn-outline-secondary">← Kembali ke Login</a>
                            </div>
                        <?php } else { ?>
                            <!-- Step 2: Input Password Baru -->
                            <p class="text-muted">Masukkan password baru Anda untuk menyelesaikan proses reset.</p>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Masukkan ulang password" required>
                            </div>
                            <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['reset_email'] ?? '') ?>">
                            <div class="d-grid gap-2">
                                <button type="submit" name="reset_password" class="btn btn-success btn-lg">🔐 Reset Password</button>
                                <a href="forgot_password.php?reset=1" class="btn btn-outline-secondary">← Mulai Ulang</a>
                            </div>
                        <?php } ?>
                    </form>
                </div>
                <div class="card-footer text-center text-muted">
                    <small><a href="login.php" class="text-decoration-none">Kembali ke Login</a> | <a href="register.php" class="text-decoration-none">Daftar Akun Baru</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>