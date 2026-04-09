<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Query untuk buku yang sedang di order (status confirmed)
$query = "SELECT books.title, books.image, SUM(order_items.quantity) as total_ordered, SUM(order_items.quantity * order_items.price) as total_revenue
FROM order_items
JOIN books ON order_items.book_id = books.id
JOIN orders ON order_items.order_id = orders.id
WHERE orders.status = 'confirmed'
GROUP BY books.id, books.title, books.image
ORDER BY total_ordered DESC";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Terorder - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php">Admin Panel</a>
            <a href="../auth/logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Laporan Buku yang Sedang Diorder</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul Buku</th>
                    <th>Total Terorder</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><img src="../uploads/<?= $row['image'] ?>" width="50" alt="Buku"></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= $row['total_ordered'] ?></td>
                    <td>Rp <?= number_format($row['total_revenue'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="dashboard_admin.php" class="btn btn-secondary">Kembali</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
