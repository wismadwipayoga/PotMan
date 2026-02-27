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
                <div class="card-header bg-warning text-dark font-weight-bold text-center">
                    <h5 class="mb-0">Edit Paket Internet</h5>
                </div>
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/hotspot/update_paket" method="POST">
                        <input type="hidden" name="old_name" value="<?= $data['profile']['name']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Paket</label>
                            <input type="text" class="form-control" name="name" value="<?= $data['profile']['name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Pengguna</label>
                            <input type="number" class="form-control" name="shared" value="<?= $data['profile']['shared-users'] ?? '1'; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kecepatan</label>
                            <input type="text" class="form-control" name="limit" value="<?= $data['profile']['rate-limit'] ?? ''; ?>" placeholder="Contoh: 1M/1M" required>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASEURL; ?>/hotspot/paket_list" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning fw-bold">Update Paket</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>