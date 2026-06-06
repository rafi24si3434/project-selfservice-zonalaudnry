<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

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
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            max-width: 520px;
            width: 100%;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(13, 110, 253, 0.05);
            animation: fadeSlideIn 0.5s ease-out;
        }

        h3 {
            text-align: center;
            color: var(--primary-color);
            font-weight: 800;
            margin-bottom: 30px;
            letter-spacing: -0.5px;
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
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
            outline: none;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
        }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h3><i class="bi bi-pencil-square me-2"></i>Edit Booking Pelanggan</h3>

    <form action="<?= site_url('admin/updateBooking/' . $booking->id) ?>" method="post">
        
        <!-- Tanggal Laundry (tanggal) -->
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Laundry</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal"
                   value="<?= htmlspecialchars($booking->tanggal) ?>" required>
        </div>

        <!-- Jam Laundry (jam) -->
        <div class="mb-3">
            <label for="jam" class="form-label">Jam Laundry</label>
            <input type="time" class="form-control" id="jam" name="jam" 
                   value="<?= htmlspecialchars($booking->jam) ?>" required>
            <div class="form-text small text-muted">Format jam harus genap kelipatan 2 jam (contoh: 08:00, 10:00).</div>
        </div>

        <!-- Pilihan Mesin Dropdown -->
        <div class="mb-4">
            <label for="mesin" class="form-label">Pilih Mesin Laundry</label>
            <select name="mesin" id="mesin" class="form-select" required>
                <?php if (!empty($mesin_list)): ?>
                    <?php foreach ($mesin_list as $m): ?>
                        <option value="<?= htmlspecialchars($m->mesin) ?>" 
                            <?= ($m->mesin == $booking->mesin) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m->mesin) ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="<?= htmlspecialchars($booking->mesin) ?>" selected>
                        <?= htmlspecialchars($booking->mesin) ?> (Mesin default)
                    </option>
                <?php endif; ?>
            </select>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary shadow-sm"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
            <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
