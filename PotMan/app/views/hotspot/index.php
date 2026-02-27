<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Manajemen Pengguna</h2>
        <div>
            <a href="<?= BASEURL; ?>/hotspot/tambah_pengguna" class="btn btn-primary btn-sm"> + Tambah Pengguna</a>
            <a href="<?= BASEURL; ?>/dashboard" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Pengguna</th>
                            <th>Paket Service</th>
                            <th class="px-4">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['users'])) : ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <p class="mb-0">Data Kosong atau Router Offline</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach($data['users'] as $us) : 
                                $isActive = (!empty($us['uptime']) && $us['uptime'] !== '0s');
                                $rowClass = $isActive ? 'table-success' : '';
                            ?>
                            <tr class="<?= $rowClass; ?>">
                                <td class="fw-semibold align-middle"><?= $us['name'] ?? '-'; ?></td>
                                <td class="align-middle"> <?= $us['profile'] ?? '-'; ?> </td>
                                <td class="px-4">
                                    <?php if($isActive) : ?>
                                        <div class="d-flex flex-column">
                                            <span class="badge rounded-pill bg-success w-fit" style="width: fit-content;">Active</span>
                                            <small class="text-success mt-1" style="font-size: 0.75rem;">Up: <?= $us['uptime']; ?></small>
                                        </div>
                                    <?php else : ?>
                                        <span class="badge rounded-pill bg-secondary">Offline</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="btn-group" role="group">
                                        <a href="<?= BASEURL; ?>/hotspot/edit_pengguna/<?= $us['name']; ?>" 
                                        class="btn btn-sm btn-outline-warning me-2">
                                        Edit
                                        </a>
                                        <a href="<?= BASEURL; ?>/hotspot/hapus_pengguna/<?= $us['name']; ?>" 
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus user <?= $us['name']; ?>?')">
                                        Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>