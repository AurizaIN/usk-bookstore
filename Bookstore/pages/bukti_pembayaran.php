<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? 0;
$user_id = $_SESSION['user']['id'];

// 🔥 QUERY SUDAH DITAMBAH CASH & KEMBALIAN
$order = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT id, user_id, total_payment, cash_paid, change_amount, created_at 
FROM orders 
WHERE id = $order_id AND user_id = $user_id
"));

if (!$order) {
    header("Location: dashboard_user.php");
    exit;
}

$items = mysqli_query($conn, "
SELECT oi.*, books.title FROM order_items oi 
JOIN books ON oi.book_id = books.id 
WHERE oi.order_id = $order_id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bukti Pembayaran - Bookstore</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.receipt {
    background: white;
    padding: 30px;
    border: 1px solid #ddd;
    border-radius: 5px;
}
.receipt-header {
    text-align: center;
    margin-bottom: 20px;
    border-bottom: 2px solid #333;
    padding-bottom: 10px;
}
.receipt-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px dotted #999;
}
.receipt-total {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    font-size: 18px;
    font-weight: bold;
}
</style>
</head>

<body style="background: #f8f9fa; padding: 20px 0;">

<div class="container">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="receipt">

<div class="receipt-header">
    <h3>📚 BOOKSTORE</h3>
    <p style="margin: 0; font-size: 14px; color: #666;">Toko Buku Online</p>
</div>

<div style="text-align: center; margin-bottom: 20px; font-size: 12px; color: #666;">
    <p style="margin: 2px 0;"><strong>Bukti Pembayaran</strong></p>
    <p style="margin: 2px 0;">No. Transaksi: #<?= $order['id']; ?></p>
    <p style="margin: 2px 0;">Tanggal: <?= date('d/m/Y H:i:s', strtotime($order['created_at'])); ?></p>
</div>

<hr style="margin: 15px 0;">

<h6 style="margin-bottom: 15px;"><strong>Detail Pembelian</strong></h6>

<?php
$no = 1;
while ($item = mysqli_fetch_assoc($items)) {
    $subtotal = $item['price'] * $item['quantity'];
?>
<div class="receipt-item">
    <span><?= $no++; ?>. <?= substr($item['title'], 0, 30); ?> (x<?= $item['quantity']; ?>)</span>
    <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
</div>
<?php } ?>

<hr style="margin: 15px 0;">

<!-- TOTAL -->
<div class="receipt-total">
    <span>TOTAL PEMBAYARAN:</span>
    <span style="color: #28a745;">
        Rp <?= number_format($order['total_payment'], 0, ',', '.'); ?>
    </span>
</div>

<hr style="margin: 10px 0;">

<!-- 💵 UANG DIBAYAR -->
<div class="receipt-item">
    <span>Uang Dibayar:</span>
    <span>
        Rp <?= number_format($order['cash_paid'] ?? 0, 0, ',', '.'); ?>
    </span>
</div>

<!-- 💸 KEMBALIAN -->
<div class="receipt-item">
    <span>Kembalian:</span>
    <span>
        Rp <?= number_format($order['change_amount'] ?? 0, 0, ',', '.'); ?>
    </span>
</div>

<hr style="margin: 15px 0;">

<div style="text-align: center; font-size: 14px; color: #27ae60; font-weight: bold;">
    ✓ PEMBAYARAN BERHASIL
</div>

<div style="text-align: center; font-size: 12px; color: #666; margin-top: 15px;">
    <p style="margin: 5px 0;">Terima kasih telah berbelanja di Bookstore</p>
    <p style="margin: 5px 0;">Semoga Anda menikmati buku-buku kami!</p>
</div>

<div style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" class="btn btn-sm btn-secondary">
        🖨️ Cetak Bukti
    </button>
</div>

<hr>

<div style="text-align: center; margin-top: 20px;">
    <a href="../user/dashboard_user.php" class="btn btn-primary">
        ← Kembali ke Dashboard
    </a>
    <a href="koleksi_buku.php" class="btn btn-success">
        📚 Belanja Lagi
    </a>
</div>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>