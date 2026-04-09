<?php
session_start();
include '../includes/koneksi.php';

// cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// cek role user (bukan admin)
if ($_SESSION['user']['role'] == 'admin') {
    header("Location: dashboard_admin.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Handle update profil
if (isset($_POST['update_profil'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Cek apakah email sudah digunakan user lain
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND id != $user_id");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email sudah digunakan user lain!";
    } else {
        $query = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Update session
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $success = "Profil berhasil diupdate!";
        } else {
            $error = "Gagal update profil: " . mysqli_error($conn);
        }
    }
}

// Handle ubah password
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Ambil password dari database
    $user_query = mysqli_query($conn, "SELECT password FROM users WHERE id=$user_id");
    $user_data = mysqli_fetch_assoc($user_query);

    if (!password_verify($current_password, $user_data['password'])) {
        $error = "Password saat ini salah!";
    } elseif ($new_password != $confirm_password) {
        $error = "Password baru dan konfirmasi tidak cocok!";
    } elseif (strlen($new_password) < 6) {
        $error = "Password baru minimal 6 karakter!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET password='$hashed_password' WHERE id=$user_id";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $success = "Password berhasil diubah!";
        } else {
            $error = "Gagal ubah password: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">👤 Profil Saya</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($error)) { ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $error; ?>
                        </div>
                    <?php } ?>

                    <?php if (isset($success)) { ?>
                        <div class="alert alert-success" role="alert">
                            <?= $success; ?>
                        </div>
                    <?php } ?>

                    <!-- Update Profil -->
                    <h4 class="mb-3">Informasi Akun</h4>
                    <form method="POST" class="mb-4">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= $_SESSION['user']['name']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= $_SESSION['user']['email']; ?>" required>
                        </div>

                        <button type="submit" name="update_profil" class="btn btn-primary">💾 Update Profil</button>
                    </form>

                    <hr>

                    <!-- Ubah Password -->
                    <h4 class="mb-3">Ubah Password</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-warning">🔑 Ubah Password</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <a href="dashboard_user.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
