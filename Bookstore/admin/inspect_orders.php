<?php
include '../includes/koneksi.php';
$res = mysqli_query($conn, "SHOW CREATE TABLE orders");
if (!$res) {
    echo "ERR: " . mysqli_error($conn);
    exit;
}
$row = mysqli_fetch_assoc($res);
echo $row['Create Table'];
?>
