<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PotMan</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background: linear-gradient(45deg, #007bff, #0056b3); color: white; shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 0 0 15px 15px; }
        .card { border: none; border-radius: 15px; transition: 0.3s; }
        .card-header { border-radius: 15px 15px 0 0 !important; font-weight: bold; border-bottom: none; }
        .table thead th { border-top: none; background-color: #f8f9fa; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }
        .btn-action { border-radius: 8px; padding: 4px 8px; }
        .status-badge { border-radius: 20px; padding: 3px 10px; font-size: 0.7rem; }
        .router-info { background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 30px; font-size: 0.85rem; }
        .table-responsive { max-height: 70vh; overflow-y: auto; }
    </style>
</head>
<body>

<nav class="navbar navbar-custom shadow-sm mb-4">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white font-weight-bold" href="<?= BASEURL; ?>/hotspot">
            <i class="fas fa-network-wired mr-2"></i> PotMan
        </a>
        <div class="d-flex align-items-center">
            <div class="router-info mr-2">
                <i class="fas fa-microchip mr-1"></i> <strong><?= $data['router_name']; ?></strong>
            </div>
            <div class="router-info d-none d-md-block">
                <i class="fas fa-globe mr-1"></i> <?= $data['router_ip']; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card bg-primary text-white shadow-sm mb-3">
                <div class="card-body d-flex align-items-center py-3">
                    <div class="mr-auto">
                        <p class="mb-0 opacity-8 small">Total Pelanggan</p>
                        <h3 class="mb-0 font-weight-bold"><?= (count($data['users']) > 0) ? count($data['users']) : '-'; ?></h3>
                    </div>
                    <i class="fas fa-user-friends fa-2x opacity-5"></i>
                </div>
            </div>
            <div class="card shadow-sm border-top border-primary" style="border-top-width: 4px !important;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                    <h6 class="mb-0 text-primary font-weight-bold"><i class="fas fa-users mr-2"></i> Pelanggan (Tamu)</h6>
                    <a href="<?= BASEURL; ?>/hotspot/tambah_pengguna" class="btn btn-primary btn-sm shadow-sm px-3">
                        <i class="fas fa-plus mr-1"></i> Tambah Pelanggan
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">Username</th>
                                    <th>Profile</th>
                                    <th>Durasi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data['users'])): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada pelanggan</td></tr>
                                <?php else: ?>
                                    <?php foreach ($data['users'] as $user) : ?>
                                    <tr>
                                        <td class="pl-4 font-weight-bold text-dark"><?= $user['name']; ?></td>
                                        <td><span class="badge badge-info status-badge"><?= (!empty($user['profile'])) ? $user['profile'] : '-'; ?></span></td>
                                        <td class="small text-muted"><i class="far fa-clock mr-1"></i> <?= $user['limit-uptime'] ?? '-'; ?></td>
                                        <td class="text-center">
                                            <a href="<?= BASEURL; ?>/hotspot/edit_pengguna/<?= urlencode($user['name']); ?>" class="btn btn-warning btn-sm btn-action text-white">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= BASEURL; ?>/hotspot/hapus_pengguna/<?= urlencode($user['name']); ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus user?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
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

        <div class="col-lg-5 mb-4">
            <div class="card bg-success text-white shadow-sm mb-3">
                <div class="card-body d-flex align-items-center py-3">
                    <div class="mr-auto">
                        <p class="mb-0 opacity-8 small">Total Paket</p>
                        <h3 class="mb-0 font-weight-bold"><?= (count($data['profiles']) > 0) ? count($data['profiles']) : '-'; ?></h3>
                    </div>
                    <i class="fas fa-cubes fa-2x opacity-5"></i>
                </div>
            </div>
            <div class="card shadow-sm border-top border-success" style="border-top-width: 4px !important;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                    <h6 class="mb-0 text-success font-weight-bold"><i class="fas fa-box mr-2"></i> Paket</h6>
                    <a href="<?= BASEURL; ?>/hotspot/tambah_paket" class="btn btn-success btn-sm shadow-sm">
                        <i class="fas fa-plus"></i> Tambah Paket
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 text-nowrap">
                            <thead>
                                <tr>
                                    <th class="pl-4">Nama</th>
                                    <th>Limit</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data['profiles'])): ?>
                                    <tr><td colspan="3" class="text-center py-4 text-muted">Kosong</td></tr>
                                <?php else: ?>
                                    <?php foreach ($data['profiles'] as $profile) : ?>
                                    <tr>
                                        <td class="pl-4 font-weight-bold small"><?= $profile['name']; ?></td>
                                        <td class="small text-muted"><?= $profile['rate-limit'] ?? '-'; ?></td>
                                        <td class="text-center">
                                            <a href="<?= BASEURL; ?>/hotspot/edit_paket/<?= urlencode($profile['name']); ?>" class="btn btn-warning btn-sm btn-action text-white">
                                                <i class="fas fa-cog"></i>
                                            </a>
                                            <a href="<?= BASEURL; ?>/hotspot/hapus_paket/<?= urlencode($profile['name']); ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus paket?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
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

    </div>

    <p class="text-center mt-4 text-muted small">© 2026 PotMan - Hotspot Management</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>