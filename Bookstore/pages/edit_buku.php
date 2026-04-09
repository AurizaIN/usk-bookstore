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

// query ambil data buku
$query = "SELECT * FROM books WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

// query ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM categories");

// jika form disubmit
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    
 // Handle file upload
$image = $buku['image']; // default gambar lama

if ($_FILES['image']['name'] != '') {
    $target_dir = "../uploads/";

    // buat folder kalau belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Validasi tipe file
    $allowed_types = array("jpg", "jpeg", "png", "gif");
    if (in_array($imageFileType, $allowed_types)) {

        // hapus gambar lama
        if ($buku['image'] != '' && file_exists("../uploads/" . $buku['image'])) {
            unlink("../uploads/" . $buku['image']);
        }

        // rename file biar unik
        $new_filename = time() . "_" . $file_name;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $new_filename;
        } else {
            $error = "Gagal upload gambar!";
        }

    } else {
        $error = "Hanya file JPG, JPEG, PNG, dan GIF!";
    }
}

    if (!isset($error)) {
        $query = "UPDATE books SET title='$title', author='$author', price=$price, category_id=$category_id, image='$image' WHERE id=$id";
        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location: buku.php");
            exit;
        } else {
            $error = "Gagal update data!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Bookstore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Edit Buku</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($error)) { ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $error; ?>
                        </div>
                    <?php } ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Buku</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= $buku['title']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Penulis</label>
                            <input type="text" class="form-control" id="author" name="author" value="<?= $buku['author']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="price" name="price" value="<?= $buku['price']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <?php 
                                $kategori = mysqli_query($conn, "SELECT * FROM categories");
                                while($k = mysqli_fetch_assoc($kategori)) { 
                                ?>
                                    <option value="<?= $k['id']; ?>" 
                                        <?= ($k['id'] == $buku['category_id']) ? 'selected' : '' ?>>
                                        <?= $k['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Buku</label>
                            <?php if ($buku['image']) { ?>
                                <div class="mb-2">
                                    <img src="uploads/<?= $buku['image']; ?>" alt="<?= $buku['title']; ?>" style="max-width: 150px; height: auto; border-radius: 5px;">
                                </div>
                            <?php } ?>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Max: 5MB). Biarkan kosong jika tidak ingin mengubah gambar.</small>
                        </div>

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-between">
                            <a href="buku.php" class="btn btn-secondary">← Kembali</a>
                            <button type="submit" name="update" class="btn btn-primary">✓ Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
