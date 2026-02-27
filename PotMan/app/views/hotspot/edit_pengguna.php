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
                <div class="card-header bg-warning text-dark font-weight-bold">
                    <h5 class="mb-0">Edit User Hotspot</h5>
                </div>
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/hotspot/update_pengguna" method="POST">
                        <input type="hidden" name="old_name" value="<?= $data['user']['name']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= $data['user']['name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="text" class="form-control" name="password" value="<?= $data['user']['password'] ?? ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Profile</label>
                            <select class="form-select" name="profile" required>
                                <?php foreach($data['profiles'] as $p) : ?>
                                    <option value="<?= $p['name']; ?>" <?= ($p['name'] == $data['user']['profile']) ? 'selected' : ''; ?>>
                                        <?= $p['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= BASEURL; ?>/hotspot" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning">Update User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>