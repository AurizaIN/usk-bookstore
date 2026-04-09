<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

// proteksi admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? 0;

// Ambil order
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT o.id, o.user_id, o.total_payment, o.status, o.created_at, o.notes, u.name, u.email FROM orders o 
JOIN users u ON o.user_id = u.id 
WHERE o.id = $order_id"));

if (!$order) {
    header("Location: manage_orders.php");
    exit;
}

$items = mysqli_query($conn, "SELECT oi.*, books.title, books.image FROM order_items oi 
JOIN books ON oi.book_id = books.id 
WHERE oi.order_id = $order_id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Bookstore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f8f9fa; padding: 20px 0;">
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Pesanan #<?= $order['id']; ?></h3>
                    <hr>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Pembeli:</strong> <?= $order['name']; ?></p>
                            <p><strong>Email:</strong> <?= $order['email']; ?></p>
                            <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total:</strong></p>
                            <h4>Rp <?= number_format($order['total_payment'], 0, ',', '.'); ?></h4>
                            <p><strong>Status:</strong> <span class="badge bg-<?= 
                                ($order['status'] == 'pending') ? 'warning' : 
                                (($order['status'] == 'confirmed') ? 'info' : 
                                (($order['status'] == 'shipped') ? 'primary' : 
                                (($order['status'] == 'delivered') ? 'success' : 'danger'))); 
                            ?>"><?= ucfirst($order['status']); ?></span></p>
                        </div>
                    </div>
                    
                    <h5 class="mt-4">Daftar Buku</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Buku</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($item = mysqli_fetch_assoc($items)) {
                                    $subtotal = $item['price'] * $item['quantity'];
                                ?>
                                <tr align-middle">
                                    <td>
                                        <div style="display: flex; gap: 10px;">
                                            <?php if ($item['image']): ?>
                                                <img src="uploads/<?= $item['image']; ?>" style="width: 40px; height: 60px; object-fit: cover; border-radius: 3px;">
                                            <?php else: ?>
                                                <div style="width: 40px; height: 60px; background: #ddd; border-radius: 3px; display: flex; align-items: center; justify-content: center;">📖</div>
                                            <?php endif; ?>
                                            <strong><?= $item['title']; ?></strong>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
                                    <td><?= $item['quantity']; ?></td>
                                    <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if ($order['notes']): ?>
                        <div class="alert alert-light">
                            <strong>Catatan:</strong> <?= $order['notes']; ?>
                        </div>
                    <?php endif; ?>
                    
                    <a href="manage_orders.php" class="btn btn-secondary">← Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
