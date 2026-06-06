<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Pelanggan - Zona Laundry</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --bg-color: #f8fafc;
            --dark-blue: #0f172a;
        }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Outfit', sans-serif;
            color: #334155;
            scroll-behavior: smooth; 
        }

        /* Navbar */
        .navbar-custom { 
            background-color: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(13, 110, 253, 0.1); 
        }
        
        .navbar-brand { 
            font-weight: 800; 
            color: var(--primary-color) !important; 
            font-size: 1.6rem; 
            letter-spacing: -0.5px;
        }
        
        .nav-link { 
            color: #475569 !important; 
            font-weight: 600; 
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            background-color: rgba(13, 110, 253, 0.05);
        }

        /* Hero Card */
        .hero-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
            color: white;
            padding: 4rem 2rem;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(13, 110, 253, 0.2), 0 8px 10px -6px rgba(13, 110, 253, 0.2);
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15) 0%, transparent 60%);
            z-index: 1;
        }

        .hero-card-content {
            position: relative;
            z-index: 2;
        }

        .hero-card img { 
            width: 110px; 
            margin-bottom: 20px;
            animation: float 4s ease-in-out infinite; 
        }

        @keyframes float { 
            0%, 100% { transform: translateY(0); } 
            50% { transform: translateY(-10px); } 
        }

        .btn-blue { 
            background-color: white; 
            color: var(--primary-color); 
            border: none; 
            font-weight: 700; 
            padding: 12px 30px;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-blue:hover { 
            background-color: #f0fdf4;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .btn-light-outline {
            background-color: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.6);
            font-weight: 700;
            padding: 10px 30px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-light-outline:hover {
            border-color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* Sections */
        .section-title { 
            font-size: 2rem; 
            font-weight: 800; 
            color: var(--dark-blue); 
            margin-bottom: 40px; 
            letter-spacing: -0.5px;
            position: relative;
        }

        .section-title::after {
            content: "";
            display: block;
            width: 50px;
            height: 4px;
            background-color: var(--primary-color);
            margin: 10px auto 0 auto;
            border-radius: 2px;
        }

        .section-title.text-start::after {
            margin: 10px 0 0 0;
        }

        .service-card {
            border: none;
            border-radius: 16px;
            padding: 30px;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 10px 10px -5px rgba(0,0,0,0.04);
        }

        .service-icon { 
            font-size: 40px; 
            color: var(--primary-color); 
            margin-bottom: 15px; 
            display: inline-block;
            transition: transform 0.3s; 
        }

        .service-card:hover .service-icon { 
            transform: scale(1.15); 
        }

        /* Price Cards */
        .price-card {
            border: none;
            border-radius: 16px;
            padding: 25px;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-top: 4px solid var(--primary-color);
        }

        .price-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.05);
        }

        /* Footer */
        footer { 
            background-color: var(--dark-blue); 
            color: #94a3b8; 
            padding: 30px 0;
            margin-top: 80px; 
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="bi bi-water me-2"></i>Zona Laundry
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav mb-2 mb-lg-0 align-items-center">
                <li class="nav-item mx-1">
                    <a class="nav-link" href="#about">About</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link" href="#layanan">Layanan</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link" href="#harga">Harga</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link" href="#outlet">Outlet</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="btn btn-outline-danger px-3 py-1.5 ms-2 small fw-bold" href="<?= site_url('pelanggan/logout') ?>"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-3" id="alert-area"></div>

<!-- Hero Welcome -->
<div class="container mt-4">
    <div class="hero-card">
        <div class="hero-card-content" data-aos="zoom-in">
            <img src="https://cdn-icons-png.flaticon.com/512/2913/2913461.png" alt="Laundry Hero">
            <h1 class="fw-extrabold mt-2">Selamat Datang, <?= htmlspecialchars($this->session->userdata('pelanggan')->nama) ?>!</h1>
            <p class="lead text-white-50 mb-4 col-md-8 mx-auto">Mesin otomatis kami siap mencuci pakaian Anda dengan bersih, cepat, dan higienis selama 24 jam nonstop.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= site_url('booking/formBooking') ?>" class="btn btn-blue shadow-sm"><i class="bi bi-calendar-check me-2"></i>Booking Sekarang</a>
                <a href="<?= site_url('booking/riwayat') ?>" class="btn btn-light-outline"><i class="bi bi-clock-history me-2"></i>Riwayat Cucian</a>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<section id="about" class="mt-5 bg-white py-5">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-md-6" data-aos="fade-right">
                <div class="card border-0 overflow-hidden shadow-sm" style="border-radius: 20px;">
                    <img src="https://images.unsplash.com/photo-1604335398980-ededcadcc37d?w=600&auto=format&fit=crop&q=80" class="img-fluid" alt="Tentang Zona Laundry">
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <h2 class="section-title text-start mb-3">Zona Laundry Self Service</h2>
                <p class="text-muted leading-relaxed">Zona Laundry adalah pelopor layanan laundry self-service otomatis terkemuka yang menghadirkan kepraktisan dan kebersihan tingkat tinggi. Pilihan terbaik bagi mahasiswa, pekerja kantoran, serta keluarga modern.</p>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="p-3 border rounded-3 bg-light">
                            <h6 class="fw-bold mb-1"><i class="bi bi-lightning-charge text-primary me-2"></i>Cuci Cepat</h6>
                            <span class="text-muted small">Selesai dalam 45 Menit</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded-3 bg-light">
                            <h6 class="fw-bold mb-1"><i class="bi bi-stars text-primary me-2"></i>Higienis</h6>
                            <span class="text-muted small">Mesin selalu steril</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Section -->
<section id="layanan" class="mt-5 py-3">
    <div class="container text-center">
        <h2 class="section-title">Layanan Terbaik Kami</h2>
        <div class="row g-4 mt-3">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 service-card text-center">
                    <div class="service-icon"><i class="bi bi-basket2"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Cuci Kiloan</h5>
                    <p class="text-muted small mb-0">Solusi cuci cepat & wangi dengan proses otomatis untuk pakaian harian Anda.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 service-card text-center">
                    <div class="service-icon"><i class="bi bi-bag"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Laundry Tas</h5>
                    <p class="text-muted small mb-0">Kembalikan kebersihan tas kesayangan Anda dengan treatment khusus kami.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 service-card text-center">
                    <div class="service-icon"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Cuci Helm</h5>
                    <p class="text-muted small mb-0">Helm bersih bebas kuman, wangi, dan nyaman dipakai berkendara kembali.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                <div class="card h-100 service-card text-center">
                    <div class="service-icon"><i class="bi bi-box-arrow-in-down"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Laundry Sepatu</h5>
                    <p class="text-muted small mb-0">Cuci sepatu kotor kesayangan Anda agar tampak bersih seperti baru lagi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Harga Section -->
<section id="harga" class="mt-5 py-5 bg-light border-top border-bottom">
    <div class="container text-center" data-aos="fade-up">
        <h2 class="section-title">Tarif Layanan</h2>
        <p class="text-muted col-md-6 mx-auto mb-4">Daftar harga flat transparan. Sangat bersahabat bagi kantong Anda.</p>
        <div class="row justify-content-center g-4 mt-2">
            <div class="col-md-4">
                <div class="price-card text-center">
                    <h5 class="fw-bold mb-3">Cuci + Kering</h5>
                    <h3 class="text-primary fw-extrabold mb-1">Rp 25.000</h3>
                    <p class="text-muted small mb-0">Kapasitas Maksimal 5 kg</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="price-card text-center">
                    <h5 class="fw-bold mb-3">Cuci Helm / Sepatu</h5>
                    <h3 class="text-primary fw-extrabold mb-1">Rp 10.000</h3>
                    <p class="text-muted small mb-0">Per Buah / Pasang</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lokasi Section -->
<section id="outlet" class="mt-5 py-3">
    <div class="container text-center" data-aos="fade-up">
        <h2 class="section-title">Lokasi Outlet</h2>
        <div class="row justify-content-center mt-3">
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 16px;">
                    <div class="text-primary fs-3 mb-2"><i class="bi bi-geo-alt-fill"></i></div>
                    <h6 class="fw-bold mb-1 text-dark">Outlet Utama</h6>
                    <p class="text-muted small mb-0">Jl. Soekarno Hatta No. 123, Kota Malang</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-center py-4 bg-primary text-white mt-5">
    <div class="container">
        <p class="small mb-0">&copy; <?= date("Y") ?> Zona Laundry. Hak cipta dilindungi undang-undang.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true
    });
</script>
<script>
    window.onload = function () {
        const message = <?= json_encode($this->session->flashdata('sukses_login')) ?>;
        if (message) {
            const alertBox = `
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;
            document.getElementById('alert-area').innerHTML = alertBox;
        }
    };
</script>
</body>
</html>
