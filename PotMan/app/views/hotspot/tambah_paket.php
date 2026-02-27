<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $data['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0 text-center">Buat Paket Baru</h5>
                </div>
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/hotspot/simpan_paket" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Paket</label>
                            <input type="text" class="form-control" name="name" placeholder="Paket-20Mbps" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Pengguna</label>
                            <input type="number" class="form-control" name="shared" value="1" min="1" required>
                            <small class="text-muted">Berapa perangkat yang bisa pakai 1 akun bersamaan?</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kecepatan</label>
                            <input type="text" class="form-control" name="limit" placeholder="Contoh: 1M/2M (Upload/Download)" required>
                            <small class="text-muted">Format: [Upload]/[Download]M</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Masa Aktif (Validity)</label>
                            <input type="text" class="form-control" name="validity" placeholder="Contoh: 1d atau 12h atau 30m" required>
                            <div class="form-text text-danger">
                                Gunakan akhiran: <strong>d</strong> (hari), <strong>h</strong> (jam), atau <strong>m</strong> (menit). <br>
                                <small class="text-muted">Contoh: 1d = 24 jam, 2h = 2 jam, 30m = 30 menit.</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASEURL; ?>/hotspot/paket_list" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">Simpan Paket</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>