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
        .card-header { border-radius: 15px 15px 0 0 !important; background: linear-gradient(45deg, #f39c12, #e67e22); }
        .btn-warning { border-radius: 8px; background: #f39c12; border: none; color: white; transition: 0.3s; font-weight: bold; }
        .btn-warning:hover { background: #e67e22; transform: translateY(-2px); color: white; }
        .input-group-text { border-radius: 8px 0 0 8px; background-color: #e9ecef; border-right: none; min-width: 45px; justify-content: center; }
        .form-control { border-radius: 0 8px 8px 0; }
        .shadow-custom { box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <div class="card shadow-lg">
                <div class="card-header text-white py-3">
                    <h5 class="mb-0 text-center"><i class="fas fa-edit mr-2"></i> Edit Paket Internet</h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted small mb-4 text-center">Perubahan pada paket akan berdampak pada semua pengguna yang menggunakan profil ini.</p>
                    
                    <form action="<?= BASEURL; ?>/hotspot/update_paket" method="POST">
                        <input type="hidden" name="old_name" value="<?= $data['profile']['name']; ?>">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Nama Paket</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-warning bg-white"><i class="fas fa-tag"></i></span>
                                </div>
                                <input type="text" name="name" id="paket_name" class="form-control" 
                                    value="<?= isset($data['profile']['name']) ? $data['profile']['name'] : ''; ?>"
                                    placeholder="Contoh: Paket_VIP atau Room-1" 
                                    pattern="^[a-zA-Z0-9_-]+$" 
                                    title="Tidak boleh ada spasi! Gunakan (_) atau (-) sebagai pemisah. Contoh: Paket_VIP"
                                    required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Jumlah Pengguna (Shared Users)</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-warning bg-white"><i class="fas fa-users"></i></span>
                                </div>
                                <input type="number" name="shared" class="form-control" 
                                       value="<?= $data['profile']['shared-users'] ?? '1'; ?>" min="1" required>
                            </div>
                            <small class="text-muted">Maksimal perangkat per akun.</small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Limit Kecepatan (Rate Limit)</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-warning bg-white"><i class="fas fa-tachometer-alt"></i></span>
                                </div>
                                <input type="text" name="limit" class="form-control" 
                                       value="<?= $data['profile']['rate-limit'] ?? ''; ?>" 
                                       placeholder="Contoh: 1M/1M" required>
                            </div>
                            <small class="text-muted">Format: Upload/Download (misal: 512k/2M)</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= BASEURL; ?>/hotspot" class="btn btn-light text-muted border">Batal</a>
                            <button type="submit" class="btn btn-warning px-5 shadow">
                                Update Paket <i class="fas fa-sync-alt ml-1"></i>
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
document.getElementById('paket_name').addEventListener('input', function() {
    let value = this.value;
    if (value.includes(' ')) {
        this.value = value.replace(/\s/g, '_');
        alert('Spasi tidak diperbolehkan! Otomatis diganti dengan underscore (_).');
    }
});
</script>
</body>
</html>