<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $data['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Service Internet</h2>
        <div>
            <a href="<?= BASEURL; ?>/hotspot/tambah_paket" class="btn btn-success btn-sm">+ Buat Paket Baru</a>
            <a href="<?= BASEURL; ?>/dashboard" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 text-center">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Paket</th>
                        <th>Jumlah Pengguna</th>
                        <th>Kecepatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['profiles'] as $p) : ?>
                    <tr>
                        <td class="fw-bold"><?= $p['name']; ?></td>
                        <td><?= $p['shared-users'] ?? '1'; ?> Pengguna</td>
                        <td><span class="badge bg-info text-dark"><?= $p['rate-limit'] ?? 'Unlimited'; ?></span></td>
                        <td>
                            <div class="btn-group">
                                <a href="<?= BASEURL; ?>/hotspot/edit_paket/<?= $p['name']; ?>" class="btn btn-sm btn-outline-warning me-2">Edit</a>
                                <a href="<?= BASEURL; ?>/hotspot/hapus_paket/<?= $p['name']; ?>" 
                                class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Hapus paket <?= $p['name']; ?>? User yang menggunakan profil ini akan terpengaruh.')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>