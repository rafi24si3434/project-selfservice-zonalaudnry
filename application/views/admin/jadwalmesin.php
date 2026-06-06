<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Mesin - Admin Panel</title>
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

        /* Cards */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            background: white;
            padding: 25px;
            margin-bottom: 30px;
        }

        .card-header-custom {
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 1.15rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1.5px solid #e2e8f0;
            padding-bottom: 12px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 16px;
            border: 1.5px solid #cbd5e1;
            font-weight: 500;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
            outline: none;
        }

        /* Table */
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

        .badge-ready {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: 600;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.85rem;
        }

        .badge-broken {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 600;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.85rem;
        }

        .badge-maintenance {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: 600;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.85rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 24px;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 24px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-shield-lock me-2"></i>Zona Laundry - Admin</span>
        <div>
            <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-light nav-btn"><i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container mt-4">
    <h3 class="fw-extrabold text-dark mb-4"><i class="bi bi-cpu me-2 text-primary"></i>Kelola Status Mesin Laundry</h3>

    <div class="row g-4">
        <!-- Form Tambah Status Mesin -->
        <div class="col-lg-4">
            <div class="card-custom">
                <div class="card-header-custom">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah / Edit Mesin
                </div>
                <form id="formStatusMesin">
                    <input type="hidden" id="id_jadwal" name="id_jadwal">
                    <div class="mb-3">
                        <label for="mesin" class="form-label">Nama Mesin</label>
                        <input type="text" name="mesin" id="mesin" class="form-control" required placeholder="Contoh: Mesin 1">
                    </div>
                    <div class="mb-4">
                        <label for="status" class="form-label">Status Saat Ini</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Ready">Ready</option>
                            <option value="Rusak">Rusak</option>
                            <option value="Pemeliharaan">Pemeliharaan</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="reset" class="btn btn-secondary" id="btnReset">Reset</button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Status Mesin -->
        <div class="col-lg-8">
            <div class="card-custom">
                <div class="card-header-custom">
                    <i class="bi bi-list-task me-2 text-primary"></i>Daftar Status Mesin Terbaru
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 10%">No</th>
                                <th class="text-start">Mesin</th>
                                <th>Status Keadaan</th>
                                <th style="width: 20%">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="tabelMesin">
                            <?php if (!empty($jadwal)): $no = 1; foreach ($jadwal as $j): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-start fw-bold text-dark"><?= htmlspecialchars($j->mesin) ?></td>
                                    <td class="text-center">
                                        <?php if ($j->status == 'Ready'): ?>
                                            <span class="badge-ready"><i class="bi bi-check-circle-fill me-1"></i>Ready</span>
                                        <?php elseif ($j->status == 'Rusak'): ?>
                                            <span class="badge-broken"><i class="bi bi-x-circle-fill me-1"></i>Rusak</span>
                                        <?php elseif ($j->status == 'Pemeliharaan'): ?>
                                            <span class="badge-maintenance"><i class="bi bi-tools me-1"></i>Pemeliharaan</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($j->status) ?></span>
                                        <?php endif ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning fw-bold px-3 btnEdit"
                                            data-id="<?= $j->id ?>"
                                            data-mesin="<?= htmlspecialchars($j->mesin) ?>"
                                            data-status="<?= $j->status ?>">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data status mesin.</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Script -->
<script>
document.getElementById('formStatusMesin').addEventListener('submit', function(e) {
    e.preventDefault();

    const id = document.getElementById('id_jadwal').value;
    const mesin = document.getElementById('mesin').value;
    const status = document.getElementById('status').value;

    const url = id ? '<?= site_url('admin/ubahStatusMesin') ?>/' + id : '<?= site_url('admin/tambahKeteranganMesin') ?>';

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `mesin=${encodeURIComponent(mesin)}&status=${encodeURIComponent(status)}`
    })
    .then(res => res.json())
    .then(response => {
        Swal.fire({
            toast: true,
            icon: response.status === 'success' ? 'success' : 'error',
            title: response.message,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });

        if (response.status === 'success') {
            document.getElementById('formStatusMesin').reset();
            document.getElementById('id_jadwal').value = '';
            document.getElementById('btnSubmit').textContent = 'Simpan';
            setTimeout(() => location.reload(), 2000);
        }
    })
    .catch(error => {
        console.error(error);
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: 'Terjadi kesalahan saat menyimpan.'
        });
    });
});

// Tombol Edit
document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('id_jadwal').value = this.dataset.id;
        document.getElementById('mesin').value = this.dataset.mesin;
        document.getElementById('status').value = this.dataset.status;
        document.getElementById('btnSubmit').textContent = 'Update';
    });
});

// Tombol Reset
document.getElementById('btnReset').addEventListener('click', function() {
    document.getElementById('id_jadwal').value = '';
    document.getElementById('btnSubmit').textContent = 'Simpan';
});
</script>

</body>
</html>
