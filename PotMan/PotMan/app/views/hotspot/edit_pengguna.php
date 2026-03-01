<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 15px; }
        /* Menggunakan gradient kuning-orange untuk mode edit */
        .card-header { border-radius: 15px 15px 0 0 !important; background: linear-gradient(45deg, #f39c12, #e67e22); }
        .btn-warning { border-radius: 8px; background: #f39c12; border: none; color: white; transition: 0.3s; font-weight: bold; }
        .btn-warning:hover { background: #e67e22; transform: translateY(-2px); color: white; }
        .input-group-text { border-radius: 8px 0 0 8px; background-color: #e9ecef; border-right: none; }
        .form-control { border-radius: 0 8px 8px 0; }
        select.form-control { border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <div class="card shadow-lg">
                <div class="card-header text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-user-edit mr-2"></i> Edit Data Pengguna</h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">Ubah informasi akun pelanggan di bawah ini. Pastikan username tetap unik.</p>
                    
                    <form action="<?= BASEURL; ?>/hotspot/update_pengguna" method="POST">
                        <input type="hidden" name="old_name" value="<?= $data['user']['name']; ?>">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Username</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-warning bg-white"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" name="username" id="user_name" class="form-control font-weight-bold" 
                                    value="<?= $data['user']['name']; ?>" 
                                    pattern="^[a-zA-Z0-9._-]+$" 
                                    title="Username tidak boleh mengandung spasi atau karakter spesial kecuali (.), (_), dan (-)"
                                    required>
                            </div>
                            <small class="text-muted">Jangan gunakan spasi. Gunakan <b>_</b> atau <b>-</b> sebagai pemisah.</small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Password</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-warning bg-white"><i class="fas fa-lock"></i></span>
                                </div>
                                <input type="text" name="password" class="form-control" 
                                       value="<?= $data['user']['password'] ?? ''; ?>" placeholder="Isi password baru...">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Paket / Profile</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-warning bg-white"><i class="fas fa-box"></i></span>
                                </div>
                                <select name="profile" class="form-control" required>
                                    <?php foreach($data['profiles'] as $p) : ?>
                                        <option value="<?= $p['name']; ?>" <?= ($p['name'] == $data['user']['profile']) ? 'selected' : ''; ?>>
                                            <?= $p['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= BASEURL; ?>/hotspot" class="btn btn-light text-muted border">Batal</a>
                            <button type="submit" class="btn btn-warning px-5 shadow">
                                Simpan Perubahan <i class="fas fa-save ml-1"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <p class="text-center mt-4 text-muted small">© 2026 PotMan - Mikrotik Management</p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Real-time checking: Otomatis mengganti spasi dengan underscore saat user mengetik
document.getElementById('user_name').addEventListener('input', function() {
    let value = this.value;
    if (value.includes(' ')) {
        this.value = value.replace(/\s/g, '_');
        alert('Spasi tidak diperbolehkan! Otomatis diganti dengan underscore (_).');
    }
});
</script>

</body>
</html>