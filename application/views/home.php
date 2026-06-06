<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zona Laundry - Solusi Laundry Modern</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- AOS Animation -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #0d6efd;
      --secondary-color: #e3f2fd;
      --accent-color: #00c6ff;
      --dark-color: #0f172a;
      --light-bg: #f8fafc;
    }

    body {
      font-family: 'Outfit', sans-serif;
      background-color: var(--light-bg);
      color: #334155;
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background-color: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(13, 110, 253, 0.1);
      transition: all 0.3s ease;
    }

    .navbar-brand {
      font-size: 1.5rem;
      letter-spacing: -0.5px;
    }

    .nav-link {
      color: #475569 !important;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-link:hover {
      color: var(--primary-color) !important;
    }

    /* Hero Section */
    .hero {
      position: relative;
      background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
      color: white;
      padding: 160px 0 100px 0;
      overflow: hidden;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15) 0%, transparent 50%);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .hero-title {
      font-weight: 800;
      line-height: 1.2;
      letter-spacing: -1px;
    }

    .hero-btn {
      padding: 12px 30px;
      font-weight: 600;
      border-radius: 50px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    .hero-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }

    /* Cards */
    .card-custom {
      border: none;
      background: white;
      border-radius: 16px;
      padding: 30px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    .card-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(13, 110, 253, 0.1), 0 10px 10px -5px rgba(13, 110, 253, 0.04);
    }

    .service-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background-color: var(--secondary-color);
      color: var(--primary-color);
      font-size: 32px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
    }

    .card-custom:hover .service-icon {
      background-color: var(--primary-color);
      color: white;
    }

    /* Section Title */
    .section-title {
      font-weight: 700;
      letter-spacing: -0.5px;
      position: relative;
      padding-bottom: 15px;
    }

    .section-title::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 4px;
      background-color: var(--primary-color);
      border-radius: 2px;
    }

    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #e3f2fd 0%, #f0f8ff 100%);
      border-top: 1px solid rgba(13, 110, 253, 0.1);
      border-bottom: 1px solid rgba(13, 110, 253, 0.1);
      padding: 80px 0;
    }

    /* Footer */
    footer {
      background-color: var(--dark-color);
      color: #94a3b8;
      padding: 40px 0;
    }

    .bubble-decor {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
      pointer-events: none;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="#">
      <i class="bi bi-water me-2"></i>Zona Laundry
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item">
          <a class="nav-link px-3" href="#tentang">Tentang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3" href="#layanan">Layanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 me-3" href="<?= site_url('admin/login') ?>"><i class="bi bi-shield-lock me-1"></i>Admin</a>
        </li>
        <li class="nav-item">
          <a href="<?= site_url('pelanggan/login') ?>" class="btn btn-primary hero-btn py-2 px-4 shadow-sm">Login & Booking</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero d-flex align-items-center">
  <div class="bubble-decor" style="width: 200px; height: 200px; top: -50px; right: -50px;"></div>
  <div class="bubble-decor" style="width: 100px; height: 100px; bottom: 50px; left: -30px;"></div>
  <div class="container hero-content">
    <div class="row align-items-center">
      <div class="col-lg-6 text-center text-lg-start" data-aos="fade-right">
        <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill mb-3">Self-Service Laundry 24 Jam</span>
        <h1 class="display-4 hero-title mb-4">Zona Laundry Self-Service Modern</h1>
        <p class="lead mb-4 text-white-50">Solusi cuci pakaian cepat, praktis, hemat, dan higienis. Booking mesin Anda secara online sekarang dan nikmati cucian wangi dalam sekejap!</p>
        <div class="d-sm-flex justify-content-center justify-content-lg-start gap-3">
          <a href="<?= site_url('pelanggan/login') ?>" class="btn btn-light btn-lg hero-btn text-primary mb-3 mb-sm-0"><i class="bi bi-calendar-check me-2"></i>Mulai Booking</a>
          <a href="#layanan" class="btn btn-outline-light btn-lg hero-btn"><i class="bi bi-info-circle me-2"></i>Lihat Layanan</a>
        </div>
      </div>
      <div class="col-lg-6 d-none d-lg-block text-center" data-aos="fade-left">
        <!-- Graphic laundry machine representation using css -->
        <div class="position-relative d-inline-block">
          <div class="card p-4 shadow-lg border-0 bg-white" style="border-radius: 24px; width: 380px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="fw-bold text-dark"><i class="bi bi-cpu me-2"></i>Mesin 1</span>
              <span class="badge bg-success rounded-pill px-3 py-1">Ready</span>
            </div>
            <div class="mx-auto my-4 position-relative" style="width: 180px; height: 180px; border-radius: 50%; border: 15px solid #e2e8f0; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle, #e0f2fe 0%, #bae6fd 100%);">
              <i class="bi bi-water text-primary spinner-border border-0" style="font-size: 60px; width: auto; height: auto; animation: spin 4s linear infinite;"></i>
            </div>
            <div class="text-center">
              <h5 class="fw-bold mb-1">Cepat & Bersih</h5>
              <p class="text-muted small mb-0">Hanya 45 Menit Cuci + Kering</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Tentang Kami -->
<section id="tentang" class="py-5 bg-white">
  <div class="container py-4" data-aos="fade-up">
    <div class="text-center mb-5">
      <h2 class="section-title">Tentang Zona Laundry</h2>
      <p class="text-muted col-md-8 mx-auto mt-3">Kami menghadirkan pengalaman laundry mandiri modern menggunakan mesin cuci otomatis berteknologi tinggi. Cocok bagi Anda yang menghargai waktu, privasi, dan kebersihan pakaian secara maksimal.</p>
    </div>
    <div class="row align-items-center mt-5">
      <div class="col-md-6" data-aos="fade-right">
        <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 20px;">
          <img src="https://images.unsplash.com/photo-1604335398980-ededcadcc37d?w=600&auto=format&fit=crop&q=80" class="img-fluid" alt="Laundry Room">
        </div>
      </div>
      <div class="col-md-6 mt-4 mt-md-0" data-aos="fade-left">
        <h4 class="fw-bold text-primary mb-3">Mengapa Memilih Kami?</h4>
        <div class="d-flex mb-3">
          <div class="me-3 text-primary"><i class="bi bi-check-circle-fill fs-4"></i></div>
          <div>
            <h6 class="fw-bold mb-1">Proses Tercepat</h6>
            <p class="text-muted small">Cukup booking, datang, dan cuci selesai dalam waktu kurang dari satu jam.</p>
          </div>
        </div>
        <div class="d-flex mb-3">
          <div class="me-3 text-primary"><i class="bi bi-check-circle-fill fs-4"></i></div>
          <div>
            <h6 class="fw-bold mb-1">Harga Transparan & Hemat</h6>
            <p class="text-muted small">Tarif flat per slot cuci. Tidak ada biaya tersembunyi.</p>
          </div>
        </div>
        <div class="d-flex mb-3">
          <div class="me-3 text-primary"><i class="bi bi-check-circle-fill fs-4"></i></div>
          <div>
            <h6 class="fw-bold mb-1">Higienitas Terjamin</h6>
            <p class="text-muted small">Mesin selalu disterilkan secara berkala untuk menjaga kebersihan pakaian Anda.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Layanan -->
<section id="layanan" class="py-5">
  <div class="container py-4">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">Layanan Kami</h2>
      <p class="text-muted col-md-8 mx-auto mt-3">Zona Laundry menyediakan layanan cuci self-service otomatis yang mencakup berbagai kebutuhan pakaian dan perlengkapan harian Anda.</p>
    </div>
    <div class="row text-center g-4">
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="card-custom h-100">
          <div class="service-icon"><i class="bi bi-basket2"></i></div>
          <h5 class="fw-bold mb-2">Cuci Pakaian Kiloan</h5>
          <p class="text-muted small mb-0">Solusi cuci cepat untuk kaos, kemeja, celana, dan pakaian harian Anda dengan proses otomatis yang wangi.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card-custom h-100">
          <div class="service-icon"><i class="bi bi-bag"></i></div>
          <h5 class="fw-bold mb-2">Perlengkapan Kamar</h5>
          <p class="text-muted small mb-0">Mesin cuci kapasitas besar kami siap menampung selimut, sprei, bed cover, hingga gorden kamar tidur Anda.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="card-custom h-100">
          <div class="service-icon"><i class="bi bi-emoji-smile"></i></div>
          <h5 class="fw-bold mb-2">Boneka & Kain Lembut</h5>
          <p class="text-muted small mb-0">Rawat boneka kesayangan Anda dengan mode putaran lembut agar tidak merusak bahan kain.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section text-center">
  <div class="container" data-aos="fade-up">
    <h2 class="fw-bold mb-3">Baju Kotor Menumpuk? Cuci Sekarang!</h2>
    <p class="text-muted col-md-6 mx-auto mb-4">Lupakan antrean panjang. Pilih mesin laundry pilihan Anda, tentukan jadwal kedatangan, dan bayar dengan QRIS secara praktis.</p>
    <a href="<?= site_url('pelanggan/login') ?>" class="btn btn-primary btn-lg hero-btn px-5"><i class="bi bi-calendar-check me-2"></i>Booking Mesin Sekarang</a>
  </div>
</section>

<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p class="mb-2 fw-bold text-white"><i class="bi bi-water me-2 text-primary"></i>Zona Laundry</p>
    <p class="small text-white-50 mb-0">&copy; <?= date('Y') ?> Zona Laundry. Semua hak cipta dilindungi.</p>
  </div>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true
  });
</script>
<style>
  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }
</style>
</body>
</html>