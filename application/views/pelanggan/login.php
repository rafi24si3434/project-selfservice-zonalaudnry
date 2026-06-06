<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pelanggan - Zona Laundry</title>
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

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(13, 110, 253, 0.1);
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-2px);
        }

        .login-logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 5px;
            letter-spacing: -1px;
        }

        .login-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 16px;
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
            margin-top: 10px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 0.9rem;
        }

        .register-text a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .back-link a {
            color: #64748b;
            text-decoration: none;
        }

        .back-link a:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-logo">
        <i class="bi bi-water me-2"></i>Zona Laundry
    </div>
    <div class="login-subtitle">Masuk untuk memesan mesin laundry Anda</div>

    <form id="formLogin">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Pengguna</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama Anda" required autofocus>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 shadow-sm" id="btnLogin">Masuk</button>
        
        <p class="register-text">
            Belum punya akun? <a href="<?= site_url('pelanggan/register') ?>">Daftar Sekarang</a>
        </p>
        <div class="back-link">
            <a href="<?= site_url('home') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
        </div>
    </form>
</div>

<!-- jQuery & AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#formLogin').submit(function(e) {
    e.preventDefault();
    $('#btnLogin').prop('disabled', true).text('Memproses...');
 
    $.ajax({
        url: '<?= site_url('pelanggan/prosesLogin') ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            $('#btnLogin').prop('disabled', false).text('Masuk');
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil',
                    text: res.message,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = res.redirect;
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Login',
                    text: res.message,
                    confirmButtonColor: '#0d6efd'
                });
            }
        },
        error: function() {
            $('#btnLogin').prop('disabled', false).text('Masuk');
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: 'Terjadi kesalahan pada server.',
                confirmButtonColor: '#0d6efd'
            });
        }
    });
});
</script>

<?php if ($this->session->flashdata('sukses')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('sukses') ?>',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

</body>
</html>