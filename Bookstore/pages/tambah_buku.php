<?php
session_start();
include '../includes/koneksi.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php?role=admin");
    exit;
}

// Cek role admin
if ($_SESSION['user']['role'] != 'admin') {
    header("Location: dashboard_user.php");
    exit;
}

// Ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['submit'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);

    // =========================
    // 🔥 HANDLE UPLOAD GAMBAR
    // =========================
    $image = '';

    if (!empty($_FILES['image']['name'])) {

        // 🔥 PATH PALING AMAN (ANTI ERROR)
        $target_dir = __DIR__ . "/../uploads/";

        $file_name = basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_types = ["jpg", "jpeg", "png", "gif"];

        if (in_array($imageFileType, $allowed_types)) {

            // Rename file biar aman
            $new_filename = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $file_name);
            $target_file = $target_dir . $new_filename;

            // Limit ukuran 5MB
            if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 5MB!";
            } else {

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image = $new_filename;
                } else {
                    $error = "Gagal upload gambar! (cek permission folder uploads)";
                }

            }

        } else {
            $error = "Hanya file JPG, JPEG, PNG, GIF!";
        }
    }

    // =========================
    // 🔥 INSERT DATABASE
    // =========================
    if (!isset($error)) {

        $query = "INSERT INTO books (title, author, price, category_id, image) 
                  VALUES ('$title', '$author', '$price', '$category_id', '$image')";

        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location: buku.php");
            exit;
        } else {
            $error = "Gagal menambahkan data!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Bookstore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg">

                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Tambah Buku Baru</h3>
                </div>

                <div class="card-body">

                    <?php if (isset($error)) { ?>
                        <div class="alert alert-danger">
                            <?= $error; ?>
                        </div>
                    <?php } ?>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php 
                                $kategori = mysqli_query($conn, "SELECT * FROM categories");
                                while($k = mysqli_fetch_assoc($kategori)) { 
                                ?>
                                    <option value="<?= $k['id']; ?>">
                                        <?= $k['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Gambar Buku</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">JPG, JPEG, PNG, GIF (Max 5MB)</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="buku.php" class="btn btn-secondary">← Kembali</a>
                            <button type="submit" name="submit" class="btn btn-success">✓ Simpan</button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
</body>
</html>