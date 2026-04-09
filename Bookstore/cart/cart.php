<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Ambil data cart user
$cart_data = mysqli_query($conn, "SELECT `cart`.`id`, `books`.`id` AS book_id, `books`.`title`, `books`.`image`, `books`.`price`, `cart`.`quantity` 
FROM `cart` 
JOIN `books` ON `cart`.`book_id` = `books`.`id` 
WHERE `cart`.`user_id` = $user_id");

if (!$cart_data) {
    die("Error: " . mysqli_error($conn));
}

$total = 0;
$cart_items = [];
while ($row = mysqli_fetch_assoc($cart_data)) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px 0; background: #f8f9fa; }
        .cart-item { transition: 0.3s; }
        .cart-item:hover { background: #fff; }
    </style>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h3 class="mb-4">🛒 Keranjang Belanja</h3>
            
            <?php if (count($cart_items) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Buku</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr class="cart-item align-middle">
                                <td>
                                    <div style="display: flex; gap: 10px;">
                                        <?php if ($item['image']): ?>
                                            <img src="../uploads/<?= $item['image']; ?>" style="width: 50px; height: 70px; object-fit: cover; border-radius: 3px;">
                                        <?php else: ?>
                                            <div style="width: 50px; height: 70px; background: #ddd; border-radius: 3px; display: flex; align-items: center; justify-content: center; font-size: 12px;">📖</div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= $item['title']; ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <div style="display: flex; gap: 5px; align-items: center;">
                                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQty(<?= $item['id']; ?>, <?= $item['quantity'] - 1; ?>)">−</button>
                                        <span><?= $item['quantity']; ?></span>
                                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQty(<?= $item['id']; ?>, <?= $item['quantity'] + 1; ?>)">+</button>
                                    </div>
                                </td>
                                <td><strong>Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <button class="btn btn-sm btn-danger" onclick="removeCart(<?= $item['id']; ?>)">Hapus</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <strong>Keranjang kosong</strong><br>
                    <a href="../pages/koleksi_buku.php" class="btn btn-sm btn-primary mt-2">Belanja Sekarang</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Pesanan</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Item:</span>
                        <strong><?= array_sum(array_column($cart_items, 'quantity')); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Harga:</span>
                        <h5><strong>Rp <?= number_format($total, 0, ',', '.'); ?></strong></h5>
                    </div>
                    <hr>
                    
                    <?php if (count($cart_items) > 0): ?>
                        <a href="checkout.php" class="btn btn-success w-100 mb-2">💳 Lanjut ke Kasir</a>
                    <?php endif; ?>
                    
                    <a href="../pages/koleksi_buku.php" class="btn btn-outline-secondary w-100">Lanjut Belanja</a>
                    <a href="../user/dashboard_user.php" class="btn btn-outline-secondary w-100 mt-2">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function removeCart(id) {
    if (confirm('Hapus dari keranjang?')) {
        window.location = 'remove_from_cart.php?id=' + id;
    }
}

function updateQty(id, qty) {
    if (qty < 1) {
        removeCart(id);
        return;
    }
    window.location = 'update_cart.php?id=' + id + '&qty=' + qty;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
