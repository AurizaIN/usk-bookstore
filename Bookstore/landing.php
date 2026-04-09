<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - Pemesanan Buku Offline</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Bookstore</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="auth/login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container text-center">
            <h1 class="display-4">Selamat Datang di Bookstore</h1>
            <h2 class="h4 mb-4">Pemesanan Buku Online, Ambil Langsung di Toko Offline</h2>
            <p class="lead mb-4">Pesan buku favorit Anda secara mudah dan siapkan tiket pickup untuk mengambilnya langsung di offline store kami. Nikmati layanan booking buku praktis, tanpa antre panjang, dan ambil pesanan saat tiba.</p>
            <p class="mb-4">Mulai dari novel, buku pelajaran, hingga bacaan khusus, semuanya bisa dipesan online dan dipilih ketika Anda sudah sampai di toko. Praktis untuk Anda yang ingin booking terlebih dahulu sebelum datang.</p>
            <a href="auth/login.php" class="btn btn-light btn-lg me-3">Pesan Sekarang</a>
            <a href="#about" class="btn btn-outline-light btn-lg">Pelajari Layanan</a>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Tentang Bookstore</h2>
            <div class="row">
                <div class="col-md-6">
                    <p>Bookstore adalah penyedia layanan pemesanan buku yang memadukan kenyamanan pemesanan online dengan pengalaman pickup offline. Anda bisa booking buku terlebih dahulu melalui platform kami, lalu langsung mengambilnya saat tiba di toko kami.</p>
                    <p>Kami membantu mengamankan stok buku yang Anda butuhkan, sehingga ketika Anda datang, pesanan sudah siap dengan tiket pickup yang mudah digunakan. Ini adalah solusi cepat untuk pelanggan yang ingin memastikan ketersediaan tanpa harus menunggu di rak.</p>
                </div>
                <div class="col-md-6">
                    <p>Layanan kami cocok untuk semua jenis pembaca: pelajar, profesional, keluarga, dan kolektor buku. Dari buku pelajaran hingga bacaan harian, semua bisa dipesan dan diambil langsung di outlet offline kami.</p>
                    <p>Bookstore hadir untuk membuat proses pembelian buku lebih terencana, efisien, dan bebas repot. Booking buku Anda sekarang, kunjungi toko, dan ambil dengan tiket yang sudah disiapkan.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Mengapa Memilih Bookstore?</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="h-100">
                        <i class="fas fa-book-open fa-3x text-primary mb-3"></i>
                        <h4>Koleksi Lengkap</h4>
                        <p>Ribuan judul buku dari berbagai genre dan kategori untuk memenuhi selera membaca Anda.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="h-100">
                        <i class="fas fa-location-dot fa-3x text-success mb-3"></i>
                        <h4>Pickup Cabang</h4>
                        <p>Ambil pesanan Anda di berbagai cabang offline kami dengan tiket pickup yang mudah digunakan.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="h-100">
                        <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                        <h4>Aman & Terpercaya</h4>
                        <p>Platform yang aman dengan sistem pembayaran terenkripsi dan dukungan pelanggan 24/7.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Hubungi Kami</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <form id="contactForm" method="POST" action="#" onsubmit="handleContactSubmit(event)">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
                            </form>
                            <div id="successMessage" class="alert alert-success mt-3" style="display: none;">
                                Terima kasih! Pesan Anda telah dikirim. Kami akan merespons dalam waktu 24 jam.
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5 text-center">
                        <div class="col-md-6 mb-3">
                            <h5>📧 Email</h5>
                            <p>support@bookstore.com</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5>📞 Telepon</h5>
                            <p>+62 (0) 812-3456-7890</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleContactSubmit(event) {
            event.preventDefault();
            const form = document.getElementById('contactForm');
            const successMessage = document.getElementById('successMessage');
            
            // Tampilkan pesan sukses
            form.style.display = 'none';
            successMessage.style.display = 'block';
            
            // Reset form dan tampilkan kembali setelah 3 detik
            setTimeout(() => {
                form.reset();
                form.style.display = 'block';
                successMessage.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
