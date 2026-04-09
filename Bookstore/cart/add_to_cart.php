<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$book_id = $_GET['book_id'] ?? 0;
$user_id = $_SESSION['user']['id'];

if ($book_id) {
    // Cek apakah item sudah ada di cart
    $check = mysqli_query($conn, "SELECT id, quantity FROM cart WHERE user_id = $user_id AND book_id = $book_id");
    
    if (mysqli_num_rows($check) > 0) {
        // Update quantity
        $existing = mysqli_fetch_assoc($check);
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE id = {$existing['id']}");
    } else {
        // Insert baru
        mysqli_query($conn, "INSERT INTO cart (user_id, book_id, quantity) VALUES ($user_id, $book_id, 1)");
    }
}

header("Location: cart.php");
exit;
?>
