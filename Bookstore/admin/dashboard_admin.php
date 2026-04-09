<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php?role=admin");
    exit;
}

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: dashboard_user.php");
    exit;
}

$users_q = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users ORDER BY role DESC, name");
$orders_q = mysqli_query($conn, "SELECT orders.id AS order_id, orders.order_code, users.name AS user_name, users.email AS user_email, orders.total_payment, orders.payment_method, orders.resi, orders.status, orders.created_at FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC");
$orders_error = null;
$orders = [];
$total_revenue = 0;
if ($orders_q) {
    while ($order = mysqli_fetch_assoc($orders_q)) {
        $orders[] = $order;
        $total_revenue += (float) $order['total_payment'];
    }
} else {
    $orders_error = mysqli_error($conn);
}
$user_count = mysqli_num_rows($users_q);
$order_count = count($orders);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-8 text-white">
            <h1 class="display-6 fw-bold mb-2">Dashboard Admin</h1>
            <p class="lead opacity-75">Kelola buku, pengguna, dan pesanan dengan tampilan yang bersih dan modern.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="reports.php" class="btn btn-light btn-lg me-2">📊 Laporan Buku</a>
            <a href="../pages/buku.php" class="btn btn-light btn-lg me-2">📚 Kelola Buku</a>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-lg">🚪 Logout</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm section-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:44px; height:44px;">U</div>
                        <div>
                            <h6 class="mb-1 text-uppercase text-secondary">Pengguna</h6>
                            <p class="mb-0 text-muted">Total user terdaftar</p>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-0"><?= $user_count; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm section-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3 rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width:44px; height:44px;">O</div>
                        <div>
                            <h6 class="mb-1 text-uppercase text-secondary">Pesanan</h6>
                            <p class="mb-0 text-muted">Total pesanan terbaru</p>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-0"><?= $order_count; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm section-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3 rounded-circle bg-warning text-white d-flex align-items-center justify-content-center" style="width:44px; height:44px;">R</div>
                        <div>
                            <h6 class="mb-1 text-uppercase text-secondary">Pendapatan</h6>
                            <p class="mb-0 text-muted">Total pembayaran</p>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-0">Rp <?= number_format($total_revenue, 0, ',', '.'); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-xl-6">
            <div class="card shadow-sm section-card">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">Daftar User Terdaftar</h5>
                    <small class="text-muted">Lihat semua akun yang telah mendaftar.</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = mysqli_fetch_assoc($users_q)) { ?>
                                    <tr>
                                        <td><?= $user['id']; ?></td>
                                        <td><?= htmlspecialchars($user['name']); ?></td>
                                        <td><?= htmlspecialchars($user['email']); ?></td>
                                        <td><?= ucfirst($user['role']); ?></td>
                                        <td><?= date('d M Y', strtotime($user['created_at'])); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow-sm section-card">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">Daftar Pesanan Buku</h5>
                    <small class="text-muted">Status pesanan terbaru dan informasi pembayaran.</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode</th>
                                    <th>User</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($orders && count($orders) > 0) {
                                    foreach ($orders as $order) { ?>
                                        <tr>
                                            <td><?= $order['order_id']; ?></td>
                                            <td><?= htmlspecialchars($order['order_code']); ?></td>
                                            <td><?= htmlspecialchars($order['user_name']); ?></td>
                                            <td>Rp <?= number_format($order['total_payment'], 0, ',', '.'); ?></td>
                                            <td><span class="badge bg-<?= $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning text-dark' : 'secondary'); ?> badge-status"><?= ucfirst($order['status']); ?></span></td>
                                            <td><?= date('d M Y H:i', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php }
                                } elseif ($orders_error) { ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">Error load pesanan: <?= htmlspecialchars($orders_error); ?></td>
                                    </tr>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada pesanan</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
