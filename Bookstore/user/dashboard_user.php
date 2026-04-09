<?php
session_start();
include '../includes/protect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php?role=user");
    exit;
}

if ($_SESSION['user']['role'] != 'user') {
    header("Location: dashboard_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">📚 Dashboard User - Bookstore</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-4">
                        <h5>Selamat datang, <?php echo $_SESSION['user']['name']; ?>!</h5>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">📖 Lihat Koleksi Buku</h5>
                                    <p class="card-text">Jelajahi berbagai buku yang tersedia</p>
                                    <a href="../pages/koleksi_buku.php" class="btn btn-primary">Lihat Buku</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">� Keranjang Belanja</h5>
                                    <p class="card-text">Lihat dan atur keranjang belanja Anda</p>
                                    <a href="../cart/cart.php" class="btn btn-success">Keranjang Saya</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">📋 Riwayat Pembelian</h5>
                                    <p class="card-text">Lihat daftar pembelian Anda</p>
                                    <a href="riwayat_pembelian.php" class="btn btn-info">Lihat Riwayat</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">�👤 Profil Saya</h5>
                                    <p class="card-text">Kelola informasi akun Anda</p>
                                    <a href="profil.php" class="btn btn-secondary">Lihat Profil</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="../auth/logout.php" class="btn btn-danger btn-lg">🚪 Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
