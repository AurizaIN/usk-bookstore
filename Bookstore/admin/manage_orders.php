<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

// proteksi admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Update status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
    header("Location: manage_orders.php");
    exit;
}

// Ambil semua orders
$orders = mysqli_query($conn, "SELECT o.id, o.order_code, u.name, u.email, o.total_payment, o.status, o.created_at FROM orders o 
JOIN users u ON o.user_id = u.id 
ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Bookstore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4"><strong>📦 Manage Pesanan</strong></h2>
            
            <div class="mb-3">
                <a href="dashboard_admin.php" class="btn btn-secondary">← Kembali</a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No Pesanan</th>
                            <th>Pembeli</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($order = mysqli_fetch_assoc($orders)) {
                        ?>
                        <tr align-middle">
                            <td><strong>#<?= $order['id']; ?></strong></td>
                            <td>
                                <strong><?= $order['name']; ?></strong><br>
                                <small class="text-muted"><?= $order['email']; ?></small>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td><strong>Rp <?= number_format($order['total_payment'], 0, ',', '.'); ?></strong></td>
                            <td>
                                <form method="POST" style="display: inline-block;">
                                    <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="pending" <?= ($order['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?= ($order['status'] == 'confirmed') ? 'selected' : ''; ?>>Dikonfirmasi</option>
                                        <option value="shipped" <?= ($order['status'] == 'shipped') ? 'selected' : ''; ?>>Dikirim</option>
                                        <option value="delivered" <?= ($order['status'] == 'delivered') ? 'selected' : ''; ?>>Diterima</option>
                                        <option value="cancelled" <?= ($order['status'] == 'cancelled') ? 'selected' : ''; ?>>Dibatalkan</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td>
                                <a href="order_detail_admin.php?order_id=<?= $order['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
