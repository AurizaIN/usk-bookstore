<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? 0;
$user_id = $_SESSION['user']['id'];

$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, user_id, total_payment FROM orders WHERE id = $order_id AND user_id = $user_id"));

if (!$order) {
    header("Location: dashboard_user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f8f9fa; padding: 40px 0;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-success">
                <div class="card-body p-5">
                    <div style="font-size: 60px; margin-bottom: 20px;">✅</div>
                    <h3 class="card-title text-success mb-3">Pesanan Berhasil Dibuat!</h3>
                    
                    <div class="alert alert-light">
                        <p class="mb-0"><strong>Nomor Pesanan:</strong></p>
                        <h4 class="text-primary">#<?= $order['id']; ?></h4>
                    </div>
                    
                    <p class="text-muted mb-4">
                        Pesanan Anda telah berhasil dibuat.<br>
                        Total belanja: <strong>Rp <?= number_format($order['total_payment'], 0, ',', '.'); ?></strong>
                    </p>
                    
                    <div class="alert alert-info mb-4">
                        <small>Silahkan tunggu konfirmasi dari admin untuk pengiriman buku Anda.</small>
                    </div>
                    
                    <a href="order_detail.php?order_id=<?= $order['id']; ?>" class="btn btn-primary btn-lg w-100 mb-2">Lihat Detail Pesanan</a>
                    <a href="../user/orders.php" class="btn btn-outline-secondary btn-lg w-100">Lihat Pesanan Saya</a>
                    <a href="../pages/koleksi_buku.php" class="btn btn-outline-primary btn-lg w-100 mt-2">Lanjut Belanja</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
