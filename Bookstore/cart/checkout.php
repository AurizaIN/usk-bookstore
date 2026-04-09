<?php
session_start();
include '../includes/protect.php';
include '../includes/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = intval($_SESSION['user']['id']);
$total = 0;
$error = '';
$cart_items = [];

// Ambil cart
$stmt = $conn->prepare("
    SELECT cart.id, books.id AS book_id, books.title, books.image, books.price, cart.quantity 
    FROM cart 
    JOIN books ON cart.book_id = books.id 
    WHERE cart.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

// PROSES BAYAR
if (isset($_POST['bayar'])) {

    $cash = $_POST['cash'] ?? 0;

    if (!is_numeric($cash)) {
        $error = "Input uang tidak valid!";
    } else {
        $cash = floatval($cash);

        if ($cash < $total) {
            $error = "Uang tidak cukup!";
        } elseif ($cash > 10000000) {
            $error = "Nominal terlalu besar!";
        } elseif ($total <= 0) {
            $error = "Total tidak valid!";
        } else {

            $kembalian = $cash - $total;

            mysqli_begin_transaction($conn);

            try {
                // Insert order
                $stmt = $conn->prepare("
                    INSERT INTO orders (user_id, total_payment, cash_paid, change_amount, status)
                    VALUES (?, ?, ?, ?, 'paid')
                ");
                $stmt->bind_param("iddd", $user_id, $total, $cash, $kembalian);
                $stmt->execute();

                $order_id = $stmt->insert_id;

                // Insert order items
                $stmt_item = $conn->prepare("
                    INSERT INTO order_items (order_id, book_id, quantity, price)
                    VALUES (?, ?, ?, ?)
                ");

                foreach ($cart_items as $item) {
                    $stmt_item->bind_param(
                        "iiid",
                        $order_id,
                        $item['book_id'],
                        $item['quantity'],
                        $item['price']
                    );
                    $stmt_item->execute();
                }

                // Hapus cart
                $stmt_del = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                $stmt_del->bind_param("i", $user_id);
                $stmt_del->execute();

                mysqli_commit($conn);

                header("Location: ../pages/bukti_pembayaran.php?order_id=" . $order_id);
                exit;

            } catch (Exception $e) {
                mysqli_rollback($conn);
                $error = "Transaksi gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f8f9fa;">
<div class="container mt-5">

<div class="card">
<div class="card-body">

<h3>💳 Kasir</h3>
<hr>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if (count($cart_items) == 0): ?>
<div class="alert alert-warning text-center">
    Keranjang kosong
</div>
<?php else: ?>

<table class="table">
<thead>
<tr>
<th>Buku</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>
<?php foreach ($cart_items as $item): ?>
<tr>
<td><?= $item['title'] ?></td>
<td>Rp <?= number_format($item['price'],0,',','.') ?></td>
<td><?= $item['quantity'] ?></td>
<td>Rp <?= number_format($item['subtotal'],0,',','.') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<h4>Total: Rp <?= number_format($total,0,',','.') ?></h4>

<form method="POST">

<div class="mt-3">
<label>Uang Dibayar</label>
<input type="number" name="cash" id="cashInput"
       class="form-control"
       required min="<?= $total ?>" max="10000000">
</div>

<div class="mt-3">
<label>Kembalian</label>
<input type="text" id="kembalian" class="form-control" readonly>
</div>

<div class="mt-3">
<button type="button" class="btn btn-sm btn-secondary" onclick="setCash(50000)">50k</button>
<button type="button" class="btn btn-sm btn-secondary" onclick="setCash(100000)">100k</button>
<button type="button" class="btn btn-sm btn-secondary" onclick="setCash(200000)">200k</button>
</div>

<button type="submit" name="bayar" class="btn btn-success mt-4 w-100" id="btnBayar">
💰 Bayar
</button>

</form>

<?php endif; ?>

</div>
</div>

</div>

<script>
const total = <?= $total ?>;
const cashInput = document.getElementById("cashInput");
const kembalian = document.getElementById("kembalian");
const btn = document.getElementById("btnBayar");

cashInput?.addEventListener("input", function() {
    let cash = parseFloat(this.value) || 0;

    if (cash > 10000000) {
        this.value = 10000000;
        cash = 10000000;
    }

    let kembali = cash - total;

    if (kembali >= 0) {
        kembalian.value = "Rp " + kembali.toLocaleString("id-ID");
        btn.disabled = false;
    } else {
        kembalian.value = "Kurang!";
        btn.disabled = true;
    }
});

function setCash(amount){
    cashInput.value = amount;
    cashInput.dispatchEvent(new Event("input"));
}
</script>

</body>
</html>