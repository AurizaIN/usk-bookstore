<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user']['id'];

if ($id) {
    mysqli_query($conn, "DELETE FROM cart WHERE id = $id AND user_id = $user_id");
}

header("Location: cart.php");
exit;
?>
