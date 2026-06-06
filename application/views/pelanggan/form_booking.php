<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Booking - Zona Laundry</title>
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
            --bg-color: #e3f2fd;
        }

        body {
            background: linear-gradient(to bottom, #f0f8ff, #ffffff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            padding: 20px;
        }

        .card-booking {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
            max-width: 500px;
            width: 100%;
            border: 1px solid rgba(13, 110, 253, 0.05);
            animation: fadeIn 0.6s ease-out-in;
        }

        h3 {
            text-align: center;
            color: var(--primary-color);
            font-weight: 800;
            margin-bottom: 25px;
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
            transform: translateY(-1px);
        }

        .btn-secondary {
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="card-booking">
    <h3><i class="bi bi-calendar-check me-2"></i>Booking Mesin</h3>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2 small"><?= $this->session->flashdata('error') ?></div>
    <?php endif ?>
    <?php if ($this->session->flashdata('sukses')): ?>
        <div class="alert alert-success py-2 small"><?= $this->session->flashdata('sukses') ?></div>
    <?php endif ?>

    <form method="post" action="<?= site_url('booking/simpanBooking') ?>">
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Pemesanan</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control"
                   value="<?= htmlspecialchars($tanggal) ?>" min="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="mb-3">
            <label for="mesin" class="form-label">Pilih Mesin Laundry</label>
            <select name="mesin" id="mesin" class="form-select" required>
                <option value="">-- Pilih Mesin --</option>
                <?php if (!empty($mesin_list)): ?>
                    <?php foreach ($mesin_list as $m): ?>
                        <option value="<?= htmlspecialchars($m->mesin) ?>"
                            <?= ($m->mesin == $selected_m) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m->mesin) ?> (Ready)
                        </option>
                    <?php endforeach ?>
                <?php else: ?>
                    <option disabled>Tidak ada mesin tersedia</option>
                <?php endif ?>
            </select>
        </div>

        <div class="mb-4">
            <label for="jam" class="form-label">Jam (Slot Tersedia)</label>
            <select name="jam" id="jam" class="form-select" required>
                <option value="">-- Pilih Jam --</option>
                <?php if (!empty($jam_list)): ?>
                    <?php foreach ($jam_list as $jam): ?>
                        <option value="<?= $jam ?>"><?= $jam ?></option>
                    <?php endforeach ?>
                <?php else: ?>
                    <option disabled>Tidak ada slot jam tersedia hari ini</option>
                <?php endif ?>
            </select>
        </div>

        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-primary shadow-sm"><i class="bi bi-check-circle me-1"></i>Simpan Booking</button>
            <a href="<?= site_url('pelanggan/dashboard') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </form>
</div>

<!-- JS Auto Reload on date/machine change -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const tanggalInput = document.getElementById("tanggal");
    const mesinInput = document.getElementById("mesin");

    function updateUrl() {
        const tanggal = tanggalInput.value;
        const mesin = mesinInput.value;
        if (tanggal) {
            window.location.href = `<?= site_url('booking/formBooking') ?>?tanggal=${tanggal}&mesin=${encodeURIComponent(mesin)}`;
        }
    }

    tanggalInput.addEventListener("change", updateUrl);
    mesinInput.addEventListener("change", updateUrl);
});
</script>

</body>
</html>
