<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

// cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// cek role
if ($_SESSION['user']['role'] == 'admin') {
    header("Location: dashboard_admin.php");
    exit;
}

// ambil parameter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';

// base query
$query = "SELECT books.*, categories.name AS kategori
          FROM books
          LEFT JOIN categories ON books.category_id = categories.id
          WHERE 1=1";

// filter search
if ($search != '') {
    $query .= " AND (books.title LIKE '%$search%' OR books.author LIKE '%$search%')";
}

// filter kategori
if ($category != '') {
    $query .= " AND books.category_id = '$category'";
}

// filter harga
if ($min_price != '') {
    $query .= " AND books.price >= '$min_price'";
}

if ($max_price != '') {
    $query .= " AND books.price <= '$max_price'";
}

$data = mysqli_query($conn, $query);

// ambil kategori untuk dropdown
$kategori_q = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Koleksi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">📚 Bookstore</span>
        <div>
            <a href="../cart/cart.php" class="btn btn-outline-light btn-sm">🛒 Keranjang</a>
            <a href="../user/riwayat_pembelian.php" class="btn btn-outline-light btn-sm">📋 Riwayat</a>
            <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-3">📚 Koleksi Buku</h2>

    <a href="../user/dashboard_user.php" class="btn btn-secondary mb-3">← Kembali</a>

    <!-- 🔍 FILTER -->
    <form method="GET" class="row g-2 mb-4">

        <div class="col-md-3">
            <input type="text" name="search" class="form-control"
                placeholder="Cari judul / penulis..."
                value="<?= $search ?>">
        </div>

        <div class="col-md-2">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                <?php while ($k = mysqli_fetch_assoc($kategori_q)) { ?>
                    <option value="<?= $k['id']; ?>"
                        <?= ($category == $k['id']) ? 'selected' : '' ?>>
                        <?= $k['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-2">
            <input type="number" name="min_price" class="form-control"
                placeholder="Harga Min"
                value="<?= $min_price ?>">
        </div>

        <div class="col-md-2">
            <input type="number" name="max_price" class="form-control"
                placeholder="Harga Max"
                value="<?= $max_price ?>">
        </div>

        <div class="col-md-3 d-flex">
            <button class="btn btn-primary w-100 me-2">🔍 Filter</button>
            <a href="koleksi_buku.php" class="btn btn-secondary w-100">Reset</a>
        </div>

    </form>

    <!-- HASIL -->
    <?php if ($search != ''): ?>
        <p>Hasil untuk: <strong><?= htmlspecialchars($search); ?></strong></p>
    <?php endif; ?>

    <div class="row">
        <?php
        $count = 0;
        while ($row = mysqli_fetch_assoc($data)) {
            $count++;
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">

                <?php if ($row['image']) { ?>
                    <img src="../uploads/<?= $row['image']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
                <?php } ?>

                <div class="card-body d-flex flex-column">
                    <h5><?= $row['title']; ?></h5>
                    <small class="text-muted"><?= $row['author']; ?></small>

                    <p class="mt-auto">
                        Rp <?= number_format($row['price'],0,',','.'); ?><br>
                        <span class="badge bg-info"><?= $row['kategori']; ?></span>
                    </p>

                    <a href="../cart/add_to_cart.php?book_id=<?= $row['id']; ?>"
                       class="btn btn-success btn-sm">
                        🛒 Tambah
                    </a>
                </div>

            </div>
        </div>
        <?php } ?>

        <?php if ($count == 0): ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Buku tidak ditemukan
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>