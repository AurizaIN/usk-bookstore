<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php?role=admin");
    exit;
}

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: dashboard_user.php");
    exit;
}

// ambil id dari URL
$id = $_GET['id'];

// query hapus
$query = "DELETE FROM books WHERE id = '$id'";
$result = mysqli_query($conn, $query);

// cek hasil
if ($result) {
    header("Location: Buku.php");
    exit;
} else {
    echo "Gagal menghapus data!";
}
?>
