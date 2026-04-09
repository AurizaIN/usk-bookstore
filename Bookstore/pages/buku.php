<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

// proteksi admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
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
    <title>Data Buku - Bookstore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4"><strong>Data Buku</strong></h2>
            
            <div class="mb-3">
                <a href="../admin/dashboard_admin.php" class="btn btn-secondary">← Kembali</a>
                <a href="tambah_buku.php" class="btn btn-success">+ Tambah Buku</a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $count = 0;
                        while ($row = mysqli_fetch_assoc($data)) {
                            $count++;
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <?php if ($row['image']) { ?>
                                    <img src="../uploads/<?= $row['image']; ?>" alt="<?= $row['title']; ?>" style="max-width: 50px; height: auto; border-radius: 3px;">
                                <?php } else { ?>
                                    <span class="text-muted">-</span>
                                <?php } ?>
                            </td>
                            <td><?= $row['title']; ?></td>
                            <td><?= $row['author']; ?></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                            <td><span class="badge bg-info"><?= $row['kategori']; ?></span></td>
                            <td>
                                <a href="edit_buku.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="hapus_buku.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php } 
                        if ($count == 0) {
                            echo "<tr><td colspan='7' class='text-center'><strong>Belum ada data buku</strong></td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
