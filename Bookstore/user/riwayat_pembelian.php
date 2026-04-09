<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Ambil semua transaksi user
$transactions = mysqli_query($conn, "SELECT id, total_payment, created_at FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembelian - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f8f9fa; padding: 20px 0;">
<div class="container">
    <h3 class="mb-4">📋 Riwayat Pembelian</h3>
    
    <div class="mb-3">
        <a href="dashboard_user.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>
    
    <?php if (mysqli_num_rows($transactions) > 0): ?>
        <div class="table-responsive">
            <table class="table bg-white">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($trans = mysqli_fetch_assoc($transactions)) {
                    ?>
                    <tr align-middle">
                        <td><strong>#<?= $trans['id']; ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($trans['created_at'])); ?></td>
                        <td><strong style="color: #28a745;">Rp <?= number_format($trans['total_payment'], 0, ',', '.'); ?></strong></td>
                        <td>
                            <a href="../pages/bukti_pembayaran.php?order_id=<?= $trans['id']; ?>" class="btn btn-sm btn-primary">
    Lihat Bukti
</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <strong>Anda belum memiliki riwayat pembelian</strong><br>
            <a href="../pages/koleksi_buku.php" class="btn btn-sm btn-primary mt-2">Mulai Belanja</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
