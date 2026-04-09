<?php
session_start();
include 'protect.php';
include 'koneksi.php';

// cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// cek role user (bukan admin)
if ($_SESSION['user']['role'] == 'admin') {
    header("Location: dashboard_admin.php");
    exit;
}

// ambil data buku
$data = mysqli_query($conn, "SELECT books.*, categories.name AS kategori
FROM books
LEFT JOIN categories ON books.category_id = categories.id");

if (!$data) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">📚 Bookstore</span>
        <div class="navbar-nav ms-auto">
            <a href="cart.php" class="nav-link btn btn-outline-light">🛒 Keranjang</a>
            <a href="riwayat_pembelian.php" class="nav-link btn btn-outline-light">📋 Riwayat</a>
            <a href="logout.php" class="nav-link btn btn-outline-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4"><strong>📚 Koleksi Buku</strong></h2>

            <div class="mb-3">
                <a href="dashboard_user.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
            </div>

            <div class="row">
                <?php
                $count = 0;
                while ($row = mysqli_fetch_assoc($data)) {
                    $count++;
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if ($row['image']) { ?>
                            <img src="uploads/<?= $row['image']; ?>" class="card-img-top" alt="<?= $row['title']; ?>" style="height: 200px; object-fit: cover;">
                        <?php } else { ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">📖 Tidak ada gambar</span>
                            </div>
                        <?php } ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $row['title']; ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted">Penulis: <?= $row['author']; ?></h6>
                            <p class="card-text mb-3 mt-auto">
                                <strong>Harga: Rp <?= number_format($row['price'], 0, ',', '.'); ?></strong><br>
                                <span class="badge bg-info">Kategori: <?= $row['kategori']; ?></span>
                            </p>
                            <a href="cart/add_to_cart.php?book_id=<?= $row['id']; ?>" class="btn btn-success btn-sm w-100">🛒 Tambah ke Keranjang</a>
                        </div>
                    </div>
                </div>
                <?php }
                if ($count == 0) {
                    echo "<div class='col-12'><div class='alert alert-info text-center'><strong>Belum ada buku tersedia</strong></div></div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>