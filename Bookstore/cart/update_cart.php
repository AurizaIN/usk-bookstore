<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$qty = $_GET['qty'] ?? 1;
$user_id = $_SESSION['user']['id'];

if ($id && $qty > 0) {
    mysqli_query($conn, "UPDATE cart SET quantity = $qty WHERE id = $id AND user_id = $user_id");
}

header("Location: cart.php");
exit;
?>
