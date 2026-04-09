<?php
include '../includes/koneksi.php';

// Buat user admin dengan password yang di-hash
$email = 'admin@bookstore.com';
$name = 'Administrator';
$role = 'admin';
$plain_password = 'admin123'; // Password asli

// Hash password menggunakan PASSWORD_DEFAULT (bcrypt)
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// Cek apakah user sudah ada
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) == 0) {
    // Insert user baru
    $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', '$role')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "✅ User admin berhasil dibuat!<br>";
        echo "Email: $email<br>";
        echo "Password: $plain_password<br>";
        echo "Password Hash: $hashed_password<br><br>";
    } else {
        echo "❌ Gagal membuat user: " . mysqli_error($conn) . "<br>";
    }
} else {
    // Update password yang sudah ada dengan hash
    $query = "UPDATE users SET password='$hashed_password' WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "✅ Password user admin berhasil di-hash!<br>";
        echo "Email: $email<br>";
        echo "Password baru: $plain_password<br><br>";
    } else {
        echo "❌ Gagal update password: " . mysqli_error($conn) . "<br>";
    }
}

echo "<a href='login.php'>← Kembali ke Login</a>";
?>
