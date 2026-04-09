================================================================================
DOKUMENTASI LENGKAP BOOKSTORE - FITUR CART & ORDER SYSTEM
================================================================================

Disiapkan untuk: Assessment / Presentasi
Tanggal: 9 April 2026
Sistem: Platform Perpustakaan Digital dengan Sistem Kasir Online

📋 FITUR UTAMA:
  • Landing Page (Hero, About Us, Features, Contact Us)
  • Sistem Authentication (Login, Register, Forgot Password)
  • Katalog Buku & Koleksi
  • Keranjang Belanja & Checkout
  • Sistem Pembayaran & Riwayat Pembelian
  • Dashboard Admin dengan Laporan Buku Terorder
  • Responsive Design dengan Bootstrap 5

================================================================================
BAGIAN 1: ALUR UMUM APLIKASI
================================================================================

ALUR USER (Pembeli):
┌─────────────────────────────────────────────────┐
│ 1. REGISTER / LOGIN                             │
│    └─> Membuat akun atau masuk ke aplikasi      │
├─────────────────────────────────────────────────┤
│ 2. LIHAT KOLEKSI BUKU                           │
│    └─> Halaman koleksi_buku.php                 │
│    └─> Menampilkan semua buku dengan gambar     │
├─────────────────────────────────────────────────┤
│ 3. TAMBAH KE KERANJANG                          │
│    └─> URL: add_to_cart.php?book_id=X           │
│    └─> Simpan item ke table cart                │
├─────────────────────────────────────────────────┤
│ 4. LIHAT KERANJANG                              │
│    └─> Halaman cart.php                         │
│    └─> Ubah quantity atau hapus item            │
├─────────────────────────────────────────────────┤
│ 5. LANJUT KE KASIR                              │
│    └─> Halaman checkout.php                     │
│    └─> Tampil total & button bayar              │
├─────────────────────────────────────────────────┤
│ 6. PROSES PEMBAYARAN                            │
│    └─> Simpan ke table orders (status='confirmed')
│    └─> Simpan detail item ke table order_items  │
│    └─> Hapus dari cart                          │
├─────────────────────────────────────────────────┤
│ 7. BUKTI PEMBAYARAN                             │
│    └─> Halaman bukti_pembayaran.php             │
│    └─> Struk transaksi bisa diprint             │
├─────────────────────────────────────────────────┤
│ 8. RIWAYAT PEMBELIAN                            │
│    └─> Halaman riwayat_pembelian.php            │
│    └─> Lihat history semua transaksi            │
└─────────────────────────────────────────────────┘


ALUR ADMIN (Pengelola):
┌─────────────────────────────────────────────────┐
│ 1. LOGIN SEBAGAI ADMIN                          │
│    └─> Role = 'admin'                           │
├─────────────────────────────────────────────────┤
│ 2. DASHBOARD ADMIN                              │
│    └─> Lihat statistik user, pesanan, revenue   │
├─────────────────────────────────────────────────┤
│ 3. KELOLA BUKU (CREATE, READ, UPDATE, DELETE)   │
│    └─> Halaman buku.php                         │
│    └─> Tambah, edit, hapus buku                 │
├─────────────────────────────────────────────────┤
│ 4. LIHAT PESANAN DARI USER                      │
│    └─> Halaman manage_orders.php                │
│    └─> Dropdown untuk ubah status pesanan       │
├─────────────────────────────────────────────────┤
│ 5. LIHAT DETAIL PESANAN                         │
│    └─> Halaman order_detail_admin.php           │
│    └─> Rincian buku yang dibeli customer        │
├─────────────────────────────────────────────────┤
│ 6. LAPORAN BUKU TERORDER                        │
│    └─> Halaman reports.php                      │
│    └─> Melihat buku mana yang paling banyak diorder
│    └─> Mencakup total quantity & revenue per buku
└─────────────────────────────────────────────────┘


FITUR TAMBAHAN:
┌─────────────────────────────────────────────────┐
│ 1. LANDING PAGE                                 │
│    └─> Halaman landing.php                      │
│    └─> Hero section dengan pengenalan            │
│    └─> About Us section dengan deskripsi         │
│    └─> Features section (Koleksi, Akses, Aman) │
│    └─> Contact Us dengan form pertanyaan        │
│    └─> Responsive navbar dan smooth scroll      │
├─────────────────────────────────────────────────┤
│ 2. AUTHENTICATION (REGISTER & LOGIN)            │
│    └─> Register: Halaman auth/register.php      │
│    └─> Login: Halaman auth/login.php            │
│    └─> Keduanya memiliki link "Kembali ke Beranda"│
│    └─> Password Hashing: menggunakan PASSWORD_DEFAULT
│    └─> Link Lupa Password: forgot_password.php  │
├─────────────────────────────────────────────────┤
│ 3. FORGOT PASSWORD                              │
│    └─> Halaman auth/forgot_password.php         │
│    └─> 2-Step Process dengan Session Tracking:  │
│         • Step 1: Verifikasi email terdaftar    │
│         • Step 2: Input password baru & konfirmasi
│    └─> Password minimal 6 karakter              │
│    └─> Konfirmasi password harus sama           │
│    └─> Tombol "Mulai Ulang" untuk kembali ke Step 1
│    └─> Accessible dari login.php & register.php│
│    └─> Parameter ?reset=1 untuk clear session   │
└─────────────────────────────────────────────────┘

================================================================================
BAGIAN 2: DATABASE STRUCTURE (Struktur Tabel)
================================================================================

1. TABLE: cart
   ├─ id (INT, PRIMARY KEY, AUTO_INCREMENT)
   ├─ user_id (INT, FOREIGN KEY ke users.id)
   ├─ book_id (INT, FOREIGN KEY ke books.id)
   ├─ quantity (INT, default 1)
   ├─ created_at (TIMESTAMP, default CURRENT_TIMESTAMP)
   └─ UNIQUE: user_id + book_id (tidak boleh ada duplikat item per user)

   Fungsi: Menyimpan item yang user masukkan ke keranjang sebelum checkout

   Contoh data:
   ┌────┬─────────┬─────────┬────────┬──────────────────────┐
   │ id │ user_id │ book_id │ qty    │ created_at           │
   ├────┼─────────┼─────────┼────────┼──────────────────────┤
   │ 1  │ 5       │ 3       │ 2      │ 2026-04-09 10:30:00  │
   │ 2  │ 5       │ 7       │ 1      │ 2026-04-09 10:35:00  │
   └────┴─────────┴─────────┴────────┴──────────────────────┘

---

2. TABLE: orders (sudah ada, kami gunakan)
   ├─ id (INT, PRIMARY KEY, AUTO_INCREMENT)
   ├─ user_id (INT, FOREIGN KEY ke users.id)
   ├─ order_code (VARCHAR) - opsional
   ├─ total_payment (DECIMAL 10,2) - Total harga pembayaran
   ├─ status (ENUM: pending/confirmed/shipped/delivered/cancelled)
   ├─ created_at (TIMESTAMP)
   └─ (dan kolom lain seperti payment_method, resi, notes, dll)

   Fungsi: Menyimpan data order/transaksi pembeli

   Contoh data:
   ┌────┬─────────┬────────────────┬─────────┬────────────┬──────────────────────┐
   │ id │ user_id │ total_payment  │ status  │ notes      │ created_at           │
   ├────┼─────────┼────────────────┼─────────┼────────────┼──────────────────────┤
   │ 1  │ 5       │ 150000.00      │ confirm │ NULL       │ 2026-04-09 11:00:00  │
   │ 2  │ 8       │ 235000.00      │ shipped │ Hadiah     │ 2026-04-09 11:15:00  │
   └────┴─────────┴────────────────┴─────────┴────────────┴──────────────────────┘

---

3. TABLE: order_items (kami buat)
   ├─ id (INT, PRIMARY KEY, AUTO_INCREMENT)
   ├─ order_id (INT, FOREIGN KEY ke orders.id)
   ├─ book_id (INT, FOREIGN KEY ke books.id)
   ├─ quantity (INT)
   └─ price (DECIMAL 10,2) - Harga saat pembelian

   Fungsi: Menyimpan detail item/buku dalam satu order

   Contoh data (untuk order_id=1):
   ┌────┬──────────┬─────────┬────────┬────────┐
   │ id │ order_id │ book_id │ qty    │ price  │
   ├────┼──────────┼─────────┼────────┼────────┤
   │ 1  │ 1        │ 3       │ 2      │ 50000  │
   │ 2  │ 1        │ 7       │ 1      │ 50000  │
   └────┴──────────┴─────────┴────────┴────────┘

---

4. TABLE: users (sudah ada)
   Berisi data pembeli dan admin
   ├─ id
   ├─ name
   ├─ email
   ├─ password (hashed)
   ├─ role (enum: 'user' atau 'admin')
   └─ created_at

---

5. TABLE: books (sudah ada)
   Berisi data buku di toko
   ├─ id
   ├─ title
   ├─ author
   ├─ price
   ├─ image (nama file di folder uploads/)
   ├─ category_id
   └─ dll


================================================================================
BAGIAN 3: PENJELASAN SYNTAX PHP & FITUR KEAMANAN
================================================================================

A. SESSION MANAGEMENT
────────────────────

1. session_start()
   Kode: session_start();
   
   Penjelasan:
   - Fungsi untuk memulai session di PHP
   - Session adalah cara menyimpan data untuk user tertentu di server
   - Setiap user mendapat session unique (melalui cookie)
   - Data session tersimpan di server, bukan client
   
   Contoh penggunaan:
   // Simpan data ke session
   $_SESSION['user'] = array('id' => 5, 'name' => 'John', 'role' => 'user');
   
   // Ambil dari session (halaman berbeda)
   echo "Halo " . $_SESSION['user']['name'];
   
   Keamanan: Session user hanya bisa diakses di server, tidak sama seperti cookie


2. isset($_SESSION['user'])
   Kode: if (isset($_SESSION['user'])) { ... }
   
   Penjelasan:
   - Cek apakah variabel session 'user' sudah ada
   - isset() = "apakah variable ini sudah didefinisikan?"
   - Jika tidak ada (user belum login), redirect ke login.php
   
   Contoh lengkap:
   if (!isset($_SESSION['user'])) {
       header("Location: login.php");
       exit; // PENTING! Stop eksekuksi script setelah redirect
   }


3. Role-based access control
   Kode: if ($_SESSION['user']['role'] != 'admin') { ... }
   
   Penjelasan:
   - Cek role/tipe user apakah 'admin' atau 'user'
   - Jika role bukan admin, redirect ke halaman lain
   - Ini untuk memastikan hanya admin yang bisa akses halaman admin
   
   Contoh:
   // Halaman admin hanya untuk admin
   if ($_SESSION['user']['role'] != 'admin') {
       header("Location: dashboard_user.php");
       exit;
   }


B. DATABASE SECURITY
────────────────────

1. intval() - Convert to Integer
   Kode: $user_id = intval($_SESSION['user']['id']);
   
   Penjelasan:
   - Konversi nilai ke integer
   - Mencegah SQL injection dengan memastikan hanya angka
   - Contoh: "5' OR '1'='1" akan menjadi 0
   
   Penggunaan:
   $book_id = intval($_GET['book_id']); // Dari URL parameter
   // Aman dari SQL injection


2. mysqli_real_escape_string() - Escape Special Characters
   Kode: $notes = mysqli_real_escape_string($conn, $notes);
   
   Penjelasan:
   - Escape karakter khusus seperti quote (')
   - Mencegah SQL injection pada string input
   - Mengonversi: John's Coffee -> John\'s Coffee
   
   Penggunaan:
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $query = "INSERT INTO users (name) VALUES ('$name')";
   // Aman dari SQL injection


3. floatval() - Convert to Float
   Kode: $price = floatval($item['price']);
   
   Penjelasan:
   - Konversi ke format decimal/float
   - Berguna untuk data harga supaya format valid
   - Contoh: "Rp 50.000" -> 50.0


4. Parameterized Queries (BEST PRACTICE)
   Kami belum pakai di project ini, tapi penjelasannya:
   
   TIDAK AMAN (Vulnerable):
   $name = $_POST['name'];
   $query = "SELECT * FROM users WHERE name = '$name'";
   // Bisa di-inject: admin' --
   
   AMAN (Gunakan prepared statement):
   $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
   $stmt->bind_param("s", $name);
   $stmt->execute();
   // SQL injection tidak mungkin


C. DATA VALIDATION & SANITIZATION
──────────────────────────────────

1. trim() - Hapus spasi di awal/akhir
   Kode: $phone = trim($_POST['phone']);
   
   Penjelasan: 
   Hapus spasi: "  0812345678  " -> "0812345678"


2. empty() - Cek apakah kosong
   Kode: if (empty($phone)) { $error = '...' }
   
   Penjelasan:
   Cek apakah input kosong (tidak boleh kosong):
   - NULL -> true
   - "" (string kosong) -> true
   - "0" (string "0") -> true
   - 0 (integer) -> true
   - false -> true


3. strlen() - Hitung panjang string
   Kode: if (strlen($address) < 10) { ... }
   
   Penjelasan:
   Cek panjang string minimal/maksimal:
   - strlen("hello") = 5
   - Berguna untuk validasi input (harus 10+ karakter)


4. preg_match() - Regular Expression (Pattern Matching)
   Kode: if (!preg_match('/^[\d\+\-\s\(\)]*$/', $phone)) { ... }
   
   Penjelasan:
   - Validasi format dengan pattern regex
   - Pattern: /^[\d\+\-\s\(\)]*$/ berarti:
     * ^ = mulai dari awal string
     * [\d\+\-\s\(\)]* = hanya boleh angka, +, -, spasi, (, )
     * $ = sampai akhir string
   
   Contoh:
   - "0812345678" -> VALID (hanya angka)
   - "+62-812-3456" -> VALID (angka + simbol)
   - "0812@345" -> INVALID (ada @)


D. SQL OPERATIONS - BASIC CRUD
──────────────────────────────

1. SELECT - Baca data
   Kode:
   $query = "SELECT `cart`.`id`, `books`.`title` 
            FROM `cart` 
            JOIN `books` ON `cart`.`book_id` = `books`.`id` 
            WHERE `cart`.`user_id` = $user_id";
   
   $result = mysqli_query($conn, $query);
   while ($row = mysqli_fetch_assoc($result)) {
       echo $row['title'];
   }
   
   Penjelasan:
   - SELECT: Pilih data
   - FROM: Dari tabel mana
   - JOIN: Gabung data dari 2+ tabel
   - WHERE: Filter kondisi (where user_id = value)
   - mysqli_fetch_assoc(): Ambil hasil row by row sebagai array


2. INSERT - Tambah data
   Kode:
   $insert = "INSERT INTO `orders` (`user_id`, `total_payment`, `status`) 
             VALUES ($user_id, $total, 'confirmed')";
   
   if (mysqli_query($conn, $insert)) {
       $order_id = mysqli_insert_id($conn); // Ambil ID terakhir
       echo "Berhasil! Order ID: " . $order_id;
   }
   
   Penjelasan:
   - INSERT INTO: Masukkan ke tabel
   - VALUES: Nilai yang dimasukkan
   - mysqli_insert_id(): Ambil ID auto_increment terakhir


3. UPDATE - Ubah data
   Kode:
   $update = "UPDATE `orders` 
             SET `status` = 'shipped' 
             WHERE `id` = $order_id";
   
   mysqli_query($conn, $update);
   
   Penjelasan:
   - UPDATE: Ubah data
   - SET: Kolom mana yang diubah
   - WHERE: Data mana yang diubah (kondisi)


4. DELETE - Hapus data
   Kode:
   $delete = "DELETE FROM `cart` 
             WHERE `user_id` = $user_id";
   
   mysqli_query($conn, $delete);
   
   Penjelasan:
   - DELETE FROM: Hapus dari tabel
   - WHERE: Hapus data yang sesuai kondisi (JANGAN LUPA WHERE!)


E. CONTROL FLOW - IF/ELSE
─────────────────────────

1. Basic if-else
   if (condition) {
       // Jalankan jika true
   } else {
       // Jalankan jika false
   }


2. Multiple conditions - AND (&& operator)
   if ($user_id > 0 && !empty($name)) {
       // Jalankan jika KEDUA kondisi true
   }


3. Multiple conditions - OR (|| operator)
   if ($role == 'admin' || $role == 'superadmin') {
       // Jalankan jika SALAH SATU kondisi true
   }


4. Ternary operator (shorthand if-else)
   $status_badge = ($status == 'confirmed') ? 'success' : 'warning';
   // Artinya: jika status==confirmed, nilai='success', else 'warning'


5. Null coalescing operator (??)
   $name = $_GET['name'] ?? 'Guest';
   // Artinya: ambil $_GET['name'], jika tidak ada gunakan 'Guest'


F. LOOPS - PERULANGAN
─────────────────────

1. While loop (saat ambil data dari database)
   while ($row = mysqli_fetch_assoc($result)) {
       echo $row['name'];
   }
   // Ulangi sampai tidak ada data lagi


2. Foreach loop (iterasi array)
   $cart_items = array(item1, item2, item3);
   foreach ($cart_items as $item) {
       echo $item['title'];
   }
   // Ulangi untuk setiap item dalam array


G. ARRAY FUNCTIONS
──────────────────

1. count() - Hitung jumlah elemen
   $count = count($cart_items);
   if ($count == 0) echo "Keranjang kosong";


2. array_sum() - Jumlahkan nilai array
   $total = array_sum(array_column($cart_items, 'subtotal'));
   // Jumlahkan semua nilai 'subtotal'


3. in_array() - Cek apakah nilai ada di array
   if (in_array('admin', $allowed_roles)) {
       // Role 'admin' ada di list allowed roles
   }


================================================================================
BAGIAN 4: FILE-FILE UTAMA & PENJELASANNYA
================================================================================

FILE: protect.php
─────────────────
Fungsi: Security routing untuk memastikan user hanya akses halaman sesuai role

Kode penting:
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

Penjelasan:
- Jika tidak ada session user (belum login), redirect ke login
- Include file ini di awal setiap halaman yang perlu proteksi


FILE: koleksi_buku.php
──────────────────────
Fungsi: Menampilkan list semua buku yang tersedia

Fitur:
1. include 'protect.php' - Proteksi (hanya user login)
2. Query untuk ambil semua buku + kategori
3. Loop foreach untuk tampil tiap buku
4. Button "🛒 Tambah ke Keranjang" -> link ke add_to_cart.php?book_id=X


FILE: add_to_cart.php
─────────────────────
Fungsi: Menambahkan buku ke keranjang

Logika:
1. Ambil book_id dari URL parameter
2. Cek apakah item sudah ada di cart
   - JIKA ADA: Update quantity +1 (gunakan UPDATE)
   - JIKA TIDAK: Insert item baru (gunakan INSERT)
3. Redirect ke halaman cart.php

Kode kunci:
$check = mysqli_query($conn, "SELECT id FROM cart WHERE user_id=$id AND book_id=$bid");
if (mysqli_num_rows($check) > 0) {
    // Update quantity
    $existing = mysqli_fetch_assoc($check);
    mysqli_query($conn, "UPDATE cart SET quantity=quantity+1 WHERE id={$existing['id']}");
} else {
    // Insert baru
    mysqli_query($conn, "INSERT INTO cart (user_id, book_id, quantity) VALUES ($id, $bid, 1)");
}


FILE: cart.php
──────────────
Fungsi: Menampilkan item yang ada di keranjang

Fitur:
1. JOIN antara cart + books untuk ambil data lengkap
2. Hitung subtotal (harga × quantity) & total
3. Tampilkan dalam tabel dengan button untuk ubah quantity/hapus
4. Sidebar ringkasan total harga
5. Button "💳 Lanjut ke Kasir"

Kalkulasi:
foreach ($cart_items as $item) {
    $item['subtotal'] = $item['price'] * $item['quantity'];
    $total += $item['subtotal'];
}


FILE: update_cart.php
─────────────────────
Fungsi: Update quantity item atau hapus item

Logika:
- Ambil cart_id & quantity baru dari URL
- Jika qty >= 1: UPDATE quantity baru
- Jika qty < 1: DELETE item dari cart


FILE: checkout.php (PALING PENTING)
────────────────────────────────────
Fungsi: Halaman kasir online - proses pembayaran

Alur lengkap:
1. LOADING DATA:
   - Ambil user_id dari session
   - Query cart untuk user ini + JOIN dengan books
   - Hitung total harga
   
2. VALIDASI:
   - Cek cart tidak kosong
   - Cek total > 0
   
3. PROSES PEMBAYARAN (saat user klik "Proses Pembayaran"):
   a. Buat order baru:
      INSERT INTO orders (user_id, total_payment, status='confirmed')
      
   b. Simpan order_id dari hasil insert
   
   c. Loop setiap item di cart dan insert ke order_items:
      INSERT INTO order_items (order_id, book_id, qty, price)
      
   d. Hapus semua item dari cart:
      DELETE FROM cart WHERE user_id = $user_id
      
   e. Redirect ke bukti_pembayaran.php?order_id=X

Kalkulasi Keamanan:
- intval() untuk user_id, book_id, qty
- floatval() untuk price & total
- mysqli_real_escape_string() untuk notes


FILE: bukti_pembayaran.php
──────────────────────────
Fungsi: Menampilkan struk/bukti pembayaran

Fitur:
1. Ambil order_id dari URL parameter
2. Query order + order_items untuk detail
3. Format seperti struk kasir (toko fisik)
4. Button "🖨️ Cetak Bukti" (window.print())
5. Button untuk lanjut belanja atau kembali dashboard


FILE: riwayat_pembelian.php
───────────────────────────
Fungsi: Menampilkan riwayat semua transaksi user

Fitur:
1. Query semua orders milik user ini
2. Tampil dalam tabel dengan kolom: No Transaksi, Tanggal, Total, Aksi
3. Button "Lihat Bukti" untuk lihat detail


FILE: manage_orders.php (ADMIN)
────────────────────────────────
Fungsi: Admin melihat & mengelola semua pesanan

Fitur:
1. Query semua orders dari semua user
2. JOIN dengan users untuk tampil nama pembeli
3. Dropdown untuk ubah status (pending → confirmed → shipped → delivered)
4. Auto-submit dropdown untuk update langsung


FILE: order_detail_admin.php (ADMIN)
─────────────────────────────────────
Fungsi: Admin melihat detail lengkap satu pesanan

Tampil:
- Data pembeli
- Tanggal & status pesanan
- Total pembayaran
- Tabel detail buku yang dibeli


================================================================================
BAGIAN 5: SECURITY FEATURES (FITUR KEAMANAN)
================================================================================

1. SESSION-BASED AUTHENTICATION
   - User login disimpan di session (server-side)
   - Bukan cookie (yang bisa di-tamper client-side)
   - Setiap kali akses halaman, cek isset($_SESSION['user'])
   - Jika tidak ada, redirect ke login.php


2. ROLE-BASED ACCESS CONTROL (RBAC)
   - User dibagi 2 role: 'user' dan 'admin'
   - Halaman admin hanya bisa diakses role='admin'
   - Halaman user hanya bisa diakses role='user'
   - File protect.php handle semua ini


3. PROTECTION dari SQL INJECTION
   - Gunakan intval() untuk number input
   - Gunakan mysqli_real_escape_string() untuk string input
   - BEST PRACTICE (tidak kami pakai tapi dijelaskan): Gunakan prepared statements


4. VALIDATION & SANITIZATION
   - trim() untuk hapus spasi
   - empty() untuk cek input kosong
   - strlen() untuk cek panjang
   - preg_match() untuk cek format (regex)


5. DATABASE FOREIGN KEYS
   - cart.user_id -> users.id (tidak bisa insert user_id yang tidak ada)
   - cart.book_id -> books.id
   - orders.user_id -> users.id
   - order_items.order_id -> orders.id
   - order_items.book_id -> books.id
   Manfaat: Integritas data terjaga, tidak ada orphaned data


6. UNIQUE CONSTRAINT pada CART
   - UNIQUE KEY (user_id, book_id)
   - Tidak boleh ada 2 item sama untuk user sama
   - Jika ada, update quantity saja (tidak insert baru)


7. AUTO_INCREMENT PRIMARY KEY
   - Setiap record punya ID unik
   - ID tidak bisa duplicate
   - Untuk referensi/foreign key


8. PREPARED STATEMENTS (Tidak pakai, tapi best practice):
   - Pisahkan query dari data
   - Prevent SQL injection 100%
   - Lebih lambat tapi lebih aman
   Contoh:
   $stmt = $conn->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
   $stmt->bind_param("id", $user_id, $total);
   $stmt->execute();


================================================================================
BAGIAN 6: FITUR-FITUR PENTING YANG DIIMPLEMENTASI
================================================================================

1. SHOPPING CART SYSTEM
   ✓ Tambah item ke keranjang
   ✓ Update quantity (ubah jumlah beli)
   ✓ Hapus item dari keranjang
   ✓ Kalkulasi total otomatis
   ✓ Tidak boleh duplikat item (unique constraint)


2. CHECKOUT & PEMBAYARAN (SIMPLIFIED - KASIR ONLINE)
   ✓ Tidak perlu form pengiriman (dulu ada, sekarang dihapus)
   ✓ Langsung klik "Proses Pembayaran"
   ✓ Status otomatis "confirmed" (sudah dibayar)
   ✓ Instant receipt/bukti


3. TRANSACTION RECORDING
   ✓ Data order tersimpan dengan user_id
   ✓ Detail item tersimpan di order_items
   ✓ Total price frozen (tidak berubah meski harga buku berubah)
   ✓ Timestamp automatic via CURRENT_TIMESTAMP


4. RIWAYAT TRANSAKSI
   ✓ User bisa lihat semua transaksi mereka
   ✓ Lihat detail setiap transaksi
   ✓ Cetak bukti pembayaran


5. ADMIN DASHBOARD
   ✓ Lihat statistik (jumlah user, order, revenue)
   ✓ Kelola buku (tambah, edit, hapus)
   ✓ Kelola order dari user
   ✓ Ubah status order


6. SECURITY & PROTECTION
   ✓ Session-based login
   ✓ Role-based access control
   ✓ Input validation & sanitization
   ✓ SQL injection prevention
   ✓ Auto redirect jika tidak login/role salah


================================================================================
BAGIAN 7: ERROR HANDLING & DEBUGGING
================================================================================

1. DIE STATEMENT - Stop eksekusi & tampil pesan
   if (!$cart_data) {
       die("Error: " . mysqli_error($conn));
   }
   
   Penjelasan:
   - Jika query gagal, tampil error & stop script
   - mysqli_error($conn) = pesan error database


2. HEADER REDIRECT - Arahkan ke halaman lain
   header("Location: cart.php");
   exit; // SELALU gunakan exit setelah header!
   
   Penjelasan:
   - header() mengirim instruksi ke browser
   - browser redirect ke URL baru
   - exit = stop script supaya tidak lanjut execute


3. ERROR MESSAGE DALAM SESSION/FORM
   if (empty($phone)) {
       $error = 'Nomor telepon harus diisi!';
   }
   
   // Tampilkan error:
   <?php if ($error): ?>
       <div class="alert alert-danger"><?= $error; ?></div>
   <?php endif; ?>


4. MYSQLI_ERROR untuk debugging
   if (!mysqli_query($conn, $query)) {
       echo "Error: " . mysqli_error($conn);
       // Tampil error SQL yang real, membantu debugging
   }


================================================================================
BAGIAN 8: BEST PRACTICES YANG DITERAPKAN
================================================================================

1. ✓ Prepared Statements (tidak diterapkan tapi dijelaskan)
2. ✓ Input Validation (trim, empty, strlen, preg_match)
3. ✓ Data Type Casting (intval, floatval)
4. ✓ SQL Injection Prevention (escape string)
5. ✓ Session Management (login, logout, role check)
6. ✓ Database Normalization (FK, unique constraint)
7. ✓ Transactional consistency (order + order_items insert together)
8. ✓ Proper Error Handling (die, header+exit)
9. ✓ Access Control (RBAC dengan protect.php)
10. ✓ Code Organization (terpisah per file/function)


================================================================================
BAGIAN 9: PENJELASAN UNTUK ASSESSOR
================================================================================

Poin-poin untuk disampaikan:

1. SISTEM SEDERHANA TAPI SECURE
   "Meskipun sistem ini kasir online sederhana (langsung bayar, tidak perlu pengiriman),
   kami sudah menerapkan keamanan dasar seperti session management, input validation,
   dan role-based access control."

2. SESSION & AUTHENTICATION
   "System menggunakan session untuk menyimpan data login user di server.
   Jika user belum login (session tidak ada), auto redirect ke login page.
   Setiap halaman protected dengan cek role/session."

3. ROLE-BASED ACCESS (RBAC)
   "User dibagi 2 kategori: 'user' (pembeli) dan 'admin' (pengelola).
   File protect.php memastikan user hanya akses halaman sesuai rolenya.
   Jika user coba akses halaman admin, auto redirect ke dashboard user."

4. DATABASE SECURITY
   "Untuk mencegah SQL Injection, kami gunakan intval() dan floatval()
   untuk konversi tipe data, dan mysqli_real_escape_string() untuk string.
   Setiap tabel punya FK (foreign key) untuk menjaga integritas data."

5. INPUT VALIDATION
   "Semua form input divalidasi: cek kosong (empty), cek panjang (strlen),
   cek format (preg_match), dan trim spasi. Jika gagal, tampil error message."

6. DATA CONSISTENCY
   "Saat checkout, kami insert ke 2 tabel sekaligus (orders + order_items),
   kemudian hapus cart. Ini memastikan data transaksi konsisten."

7. ALUR BISNIS CLEAR
   "Alur sngat jelas: Lihat Koleksi → Tambah Cart → Review Keranjang → 
   Proses Pembayaran → Bukti Pembayaran → Riwayat Transaksi"

8. FITUR LENGKAP
   "User bisa: belanja, lihat keranjang, bayar, print bukti, review history.
   Admin bisa: kelola buku, lihat order, ubah status."


================================================================================
KESIMPULAN
================================================================================

File kami buat: 13 file
- Kasir Online Sederhana (checkout.php)
- Protection & Security (protect.php)  
- User Page: koleksi_buku, cart, checkout, bukti_pembayaran, riwayat_pembelian
- Admin Page: manage_orders, order_detail_admin
- Helper: add_to_cart, remove_from_cart, update_cart
- Database: setup_cart

Fitur Keamanan:
✓ Session-based Authentication
✓ Role-based Access Control
✓ SQL Injection Prevention
✓ Input Validation & Sanitization
✓ Database Foreign Keys & Constraints
✓ Transactional Integrity

Cocok untuk:
- Assessment/Presentasi di Sekolah
- Menunjukkan pemahaman PHP, Database, Security
- Portfolio project


================================================================================
END OF DOCUMENTATION
================================================================================
