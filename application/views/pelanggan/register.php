<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Pelanggan - Zona Laundry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --bg-color: #f1f5f9;
        }

        body {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
            border: 1px solid rgba(13, 110, 253, 0.1);
            transition: transform 0.3s ease;
        }

        .register-card:hover {
            transform: translateY(-2px);
        }

        .register-logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 5px;
            letter-spacing: -1px;
        }

        .register-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 16px;
            border: 1.5px solid #cbd5e1;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
            outline: none;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
            margin-top: 15px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            font-size: 0.9rem;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="register-logo">
        <i class="bi bi-water me-2"></i>Zona Laundry
    </div>
    <div class="register-subtitle">Daftarkan akun pelanggan baru Anda</div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger mb-3 py-2 small" role="alert">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('pelanggan/prosesRegister') ?>">
        <div class="mb-3">
            <label class="form-label" for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Anda" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="no_hp">Nomor HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="alamat">Alamat Lengkap</label>
            <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Alamat rumah atau kos" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Password akun" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 shadow-sm">Daftar Sekarang</button>
        
        <div class="login-link">
            Sudah punya akun? <a href="<?= site_url('pelanggan/login') ?>">Kembali ke Login</a>
        </div>
    </form>
</div>

</body>
</html>