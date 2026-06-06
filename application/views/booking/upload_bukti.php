<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Bukti Pembayaran - Zona Laundry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --bg-color: #f1f5f9;
        }

        body {
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Outfit', sans-serif;
            padding: 20px;
        }

        .card-upload {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 520px;
            border: 1px solid rgba(13, 110, 253, 0.05);
            animation: fadeIn 0.6s ease-out;
            text-align: center;
        }

        h3 {
            color: var(--primary-color);
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .img-thumbnail {
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            padding: 10px;
            margin-bottom: 20px;
            max-width: 220px;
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
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        }

        .btn-success {
            background-color: #10b981;
            border: none;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-success:hover {
            background-color: #059669;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="card-upload">
    <h3><i class="bi bi-qr-code-scan me-2"></i>Pembayaran QRIS</h3>
    <p class="text-muted small mb-4">Silakan scan kode QRIS di bawah ini melalui e-wallet / mobile banking Anda, lalu unggah struk/bukti pembayarannya.</p>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2 small mb-3 text-start"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <img src="<?= base_url('assets/qris.jpg') ?>" class="img-fluid img-thumbnail shadow-sm animate-pulse" alt="QRIS Pembayaran">

    <form method="post" action="<?= site_url('booking/prosesUploadBukti/' . $booking->id) ?>" enctype="multipart/form-data" class="mt-2 text-start">
        <div class="mb-4">
            <label class="form-label">Pilih File Bukti (JPG/PNG/PDF)</label>
            <input type="file" name="bukti" class="form-control" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success shadow-sm"><i class="bi bi-cloud-upload me-1"></i>Kirim Bukti Pembayaran</button>
            <a href="<?= site_url('booking/riwayat') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat</a>
        </div>
    </form>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('upload_sukses')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata("upload_sukses") ?>',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
<?php endif; ?>

</body>
</html>
