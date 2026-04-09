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
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 0;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            background: #f8f9fa;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        footer {
            background: #212529;
            color: white;
            padding: 30px 0;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">📚 Bookstore</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light ms-2" href="auth/login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="home" class="hero text-center">
    <div class="container">
        <p class="badge bg-light text-dark mb-3">📍 Pickup Offline System</p>
        <h1 class="display-4 fw-bold">Selamat Datang di Bookstore</h1>
        <h2 class="h5 mb-4">Pemesanan Buku Online, Ambil Langsung di Toko Offline</h2>

        <p class="lead mb-4">
            Pesan buku favorit Anda secara mudah dan ambil langsung di toko tanpa antre.
        </p>

        <a href="auth/login.php" class="btn btn-light btn-lg me-3">Pesan Sekarang</a>
        <a href="#about" class="btn btn-outline-light btn-lg">Pelajari Layanan</a>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center section-title">Tentang Bookstore</h2>

        <div class="row">
            <div class="col-md-6">
                <p>
                    Bookstore adalah layanan pemesanan buku online dengan sistem pickup offline.
                    Anda bisa booking buku terlebih dahulu lalu mengambilnya langsung di toko.
                </p>
            </div>
            <div class="col-md-6">
                <p>
                    Cocok untuk pelajar, profesional, dan pecinta buku yang ingin praktis
                    tanpa harus mencari langsung di toko.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center section-title">Mengapa Memilih Bookstore?</h2>

        <div class="row text-center">

            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-book-open fa-2x text-primary"></i>
                    </div>
                    <h5>Koleksi Lengkap</h5>
                    <p>Ribuan buku tersedia dari berbagai kategori.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-location-dot fa-2x text-success"></i>
                    </div>
                    <h5>Pickup Mudah</h5>
                    <p>Ambil buku langsung di toko tanpa antre.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt fa-2x text-warning"></i>
                    </div>
                    <h5>Aman</h5>
                    <p>Sistem terpercaya dan mudah digunakan.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center section-title">Hubungi Kami</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg p-4">

                    <form method="POST" action="contact_process.php">

                        <div class="mb-3">
                            <input type="text" class="form-control" name="name" placeholder="Nama" required>
                        </div>

                        <div class="mb-3">
                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control" name="subject" placeholder="Subjek" required>
                        </div>

                        <div class="mb-3">
                            <textarea class="form-control" name="message" rows="4" placeholder="Pesan..." required></textarea>
                        </div>

                        <button class="btn btn-primary w-100">Kirim Pesan</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">

        <hr class="border-light opacity-25">

        <p class="mb-1 fw-semibold">
            © 2026 Bookstore. All Rights Reserved.
        </p>

        <small class="d-block text-light opacity-75">
            Website pemesanan buku dengan sistem pickup offline
        </small>

        <small class="d-block text-light opacity-50 mt-1">
            Built using PHP & Bootstrap
        </small>

        <small class="d-block text-light opacity-50 mt-1">
            Created by Riza
        </small>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>