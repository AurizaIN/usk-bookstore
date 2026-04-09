<?php
// Protection untuk memastikan user hanya akses halaman sesuai rolenya

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil role dari session
$user_role = $_SESSION['user']['role'] ?? null;

// Jika akses halaman admin tapi user biasa
if ($user_role === 'user' && strpos($_SERVER['PHP_SELF'], 'admin') !== false) {
    header("Location: dashboard_user.php");
    exit;
}

// Jika akses halaman admin tapi user biasa (buku, manage_orders, dll)
$admin_pages = array('buku.php', 'manage_orders.php', 'order_detail_admin.php', 'dashboard_admin.php', 'alter_table.php', 'create_admin.php', 'hash_passwords.php');
$current_page = basename($_SERVER['PHP_SELF']);

if ($user_role === 'user' && in_array($current_page, $admin_pages)) {
    header("Location: dashboard_user.php");
    exit;
}

// Jika akses halaman user tapi admin
$user_pages = array('koleksi_buku.php', 'cart.php', 'checkout.php', 'bukti_pembayaran.php', 'riwayat_pembelian.php');

if ($user_role === 'admin' && in_array($current_page, $user_pages)) {
    header("Location: dashboard_admin.php");
    exit;
}
?>
