<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Ambil semua pesanan user
$orders = mysqli_query($conn, "SELECT id, total_payment, status, created_at FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f8f9fa; padding: 20px 0;">
<div class="container">
    <h3 class="mb-4">📋 Pesanan Saya</h3>
    
    <div class="mb-3">
        <a href="dashboard_user.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>
    
    <?php if (mysqli_num_rows($orders) > 0): ?>
        <div class="table-responsive">
            <table class="table bg-white">
                <thead class="table-light">
                    <tr>
                        <th>No Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($order = mysqli_fetch_assoc($orders)) {
                    ?>
                    <tr align-middle">
                        <td><strong>#<?= $order['id']; ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td><strong>Rp <?= number_format($order['total_payment'], 0, ',', '.'); ?></strong></td>
                        <td>
                            <span class="badge bg-<?= 
                                ($order['status'] == 'pending') ? 'warning' : 
                                (($order['status'] == 'confirmed') ? 'info' : 
                                (($order['status'] == 'shipped') ? 'primary' : 
                                (($order['status'] == 'delivered') ? 'success' : 'danger'))); 
                            ?>">
                                <?= ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="order_detail.php?order_id=<?= $order['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <strong>Anda belum memiliki pesanan</strong><br>
            <a href="../pages/koleksi_buku.php" class="btn btn-sm btn-primary mt-2">Mulai Belanja</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
