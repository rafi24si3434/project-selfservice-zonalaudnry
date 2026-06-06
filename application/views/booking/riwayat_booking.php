<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Booking - Zona Laundry</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --bg-color: #f1f5f9;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Outfit', sans-serif;
            color: #334155;
        }

        .navbar-custom {
            background-color: white;
            border-bottom: 1px solid rgba(13, 110, 253, 0.1);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            letter-spacing: -0.5px;
        }

        .card-status {
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            background: white;
            padding: 30px;
        }

        .badge-verified {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
        }

        .badge-rejected {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
        }

        .table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            color: #334155;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-upload {
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('pelanggan/dashboard') ?>"><i class="bi bi-water me-2"></i>Zona Laundry</a>
        <a href="<?= site_url('pelanggan/dashboard') ?>" class="btn btn-outline-primary btn-sm fw-bold">Kembali ke Dashboard</a>
    </div>
</nav>

<!-- Riwayat Booking -->
<div class="container mt-5" data-aos="fade-up">
    <div class="card card-status">
        <h3 class="text-center text-primary fw-extrabold mb-4"><i class="bi bi-clock-history me-2"></i>Riwayat Booking Anda</h3>

        <?php if ($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success text-center py-2 small"><?= $this->session->flashdata('sukses') ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%">No</th>
                        <th>Tanggal Cuci</th>
                        <th>Jam Cuci</th>
                        <th>Mesin</th>
                        <th>Waktu Booking</th>
                        <th>Status Pembayaran</th>
                        <th>Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pemesanan laundry.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($riwayat as $row): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($row->tanggal)) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row->jam) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row->mesin) ?></td>
                            <td class="text-center small text-muted"><?= date('d-m-Y H:i', strtotime($row->waktu_pesan)) ?></td>
                            
                            <!-- Payment Status & Upload Action -->
                            <td class="text-center">
                                <?php if ($row->status_pembayaran === 'sudah'): ?>
                                    <span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Sudah Upload</span>
                                <?php else: ?>
                                    <a href="<?= site_url('booking/uploadBukti/' . $row->id) ?>" class="btn btn-primary btn-upload shadow-sm"><i class="bi bi-cloud-upload me-1"></i>Upload Bukti</a>
                                <?php endif; ?>
                            </td>

                            <!-- Verification Status -->
                            <td class="text-center">
                                <?php
                                if ($row->status_verifikasi === 'diterima') {
                                    echo "<span class='badge-verified'><i class='bi bi-check-circle-fill me-1'></i>Silakan Cuci</span>";
                                } elseif ($row->status_verifikasi === 'ditolak') {
                                    echo "<span class='badge-rejected'><i class='bi bi-x-circle-fill me-1'></i>Bukti Ditolak</span>";
                                } else {
                                    echo "<span class='badge-pending'><i class='bi bi-hourglass-split me-1'></i>Menunggu Verifikasi</span>";
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Animasi AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({ duration: 600 });</script>

<!-- SweetAlert Notif Upload Sukses -->
<?php if ($this->session->flashdata('upload_sukses')): ?>
<script>
    Swal.fire({
        title: 'Terima Kasih!',
        text: '<?= $this->session->flashdata("upload_sukses") ?>',
        icon: 'success',
        timer: 3500,
        timerProgressBar: true,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

</body>
</html>
