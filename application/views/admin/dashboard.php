<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Zona Laundry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        }

        /* Navbar */
        .navbar-custom {
            background-color: var(--dark-blue);
            color: white;
            border-bottom: 2px solid var(--primary-color);
        }

        .navbar-brand {
            font-weight: 800;
            color: white !important;
            letter-spacing: -0.5px;
        }

        .nav-btn {
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 16px;
        }

        /* Stat Cards */
        .stat-card {
            border: none;
            border-radius: 16px;
            padding: 20px;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Table */
        .card-table {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            background: white;
            padding: 25px;
        }

        .table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.5px;
            padding: 14px;
        }

        .table td {
            padding: 14px;
            color: #334155;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .badge-verified {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.85rem;
        }

        .badge-rejected {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.85rem;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-shield-lock me-2"></i>Zona Laundry - Admin</span>
        <div>
            <a href="<?= site_url('admin/jadwalMesin') ?>" class="btn btn-light nav-btn me-2"><i class="bi bi-cpu me-1"></i>Jadwal Mesin</a>
            <a href="<?= site_url('admin/logout') ?>" class="btn btn-outline-light nav-btn"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </div>
    </div>
</nav>

<!-- Container -->
<div class="container mt-4">
    
    <!-- Stats Row -->
    <?php
    $total_bookings = !empty($booking) ? count($booking) : 0;
    $pending_verif = 0;
    $approved_bookings = 0;
    $rejected_bookings = 0;
    if ($total_bookings > 0) {
        foreach ($booking as $b) {
            if ($b->status_verifikasi === 'diterima') {
                $approved_bookings++;
            } elseif ($b->status_verifikasi === 'ditolak') {
                $rejected_bookings++;
            } elseif ($b->status_verifikasi === 'pending' && $b->bukti_pembayaran) {
                $pending_verif++;
            }
        }
    }
    ?>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold">Total Booking</span>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_bookings ?></h3>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold">Perlu Verifikasi</span>
                    <h3 class="fw-bold mb-0 mt-1"><?= $pending_verif ?></h3>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold">Booking Diterima</span>
                    <h3 class="fw-bold mb-0 mt-1"><?= $approved_bookings ?></h3>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold">Booking Ditolak</span>
                    <h3 class="fw-bold mb-0 mt-1"><?= $rejected_bookings ?></h3>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Booking -->
    <div class="card-table">
        <h4 class="mb-4 fw-bold text-dark"><i class="bi bi-table me-2 text-primary"></i>Daftar Pemesanan Laundry</h4>

        <?php if ($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success py-2 small text-center mb-3">
                <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('sukses') ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%">No</th>
                        <th class="text-start">Pelanggan</th>
                        <th>Tanggal Cuci</th>
                        <th>Jam</th>
                        <th>Mesin</th>
                        <th>Waktu Order</th>
                        <th>Bukti Pembayaran</th>
                        <th>Verifikasi Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($booking)): $no = 1; foreach ($booking as $b): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-start fw-bold text-dark"><?= htmlspecialchars($b->nama) ?></td>
                        <td class="text-center fw-bold text-primary"><?= date('d-m-Y', strtotime($b->tanggal)) ?></td>
                        <td class="text-center"><?= htmlspecialchars($b->jam) ?></td>
                        <td class="text-center"><?= htmlspecialchars($b->mesin) ?></td>
                        <td class="text-center small text-muted"><?= date('d-m-Y H:i', strtotime($b->waktu_pesan)) ?></td>
                        <td class="text-center">
                            <?php if ($b->bukti_pembayaran): ?>
                                <a href="<?= base_url('uploads/' . $b->bukti_pembayaran) ?>" target="_blank" class="btn btn-outline-info btn-sm px-3 fw-bold"><i class="bi bi-eye me-1"></i>Lihat Struk</a>
                            <?php else: ?>
                                <span class="text-muted small">Belum Upload</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($b->status_verifikasi === 'diterima'): ?>
                                <span class="badge-verified"><i class="bi bi-check-circle-fill me-1"></i>Diterima</span>
                            <?php elseif ($b->status_verifikasi === 'ditolak'): ?>
                                <span class="badge-rejected"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>
                            <?php elseif ($b->bukti_pembayaran): ?>
                                <form action="<?= site_url('admin/verifikasi') ?>" method="post" class="d-flex justify-content-center gap-1">
                                    <input type="hidden" name="id_booking" value="<?= $b->id ?>">
                                    <button name="aksi" value="verifikasi" class="btn btn-success btn-sm px-3 fw-bold">Terima</button>
                                    <button name="aksi" value="tolak" class="btn btn-danger btn-sm px-3 fw-bold">Tolak</button>
                                </form>
                            <?php else: ?>
                                <span class="badge-pending"><i class="bi bi-hourglass me-1"></i>Menunggu Struk</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/editBooking/' . $b->id) ?>" class="btn btn-warning btn-sm fw-bold px-3"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data pemesanan laundry.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($this->session->flashdata('sukses_update')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('sukses_update') ?>',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
    });
</script>
<?php endif; ?>

</body>
</html>
