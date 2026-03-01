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
        .card-header { border-radius: 15px 15px 0 0 !important; background: linear-gradient(45deg, #007bff, #0056b3); }
        .btn-primary { border-radius: 8px; background: #007bff; border: none; transition: 0.3s; }
        .btn-primary:hover { background: #0056b3; transform: translateY(-2px); }
        .input-group-text { border-radius: 8px 0 0 8px; background-color: #e9ecef; border-right: none; }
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
                    <h5 class="mb-0"><i class="fas fa-box-open mr-2"></i> Buat Paket Baru (User Profile)</h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">Tentukan limit kecepatan dan masa aktif untuk paket hotspot pelanggan.</p>
                    
                    <form action="<?= BASEURL; ?>/hotspot/simpan_paket" method="POST">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Nama Paket</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                </div>
                                <input type="text" name="name" id="paket_name" class="form-control" 
                                    value="<?= isset($data['profile']['name']) ? $data['profile']['name'] : ''; ?>"
                                    placeholder="Contoh: Paket_VIP atau Room-1" 
                                    pattern="^[a-zA-Z0-9_-]+$" 
                                    title="Tidak boleh ada spasi! Gunakan (_) atau (-) sebagai pemisah. Contoh: Paket_VIP"
                                    required>
                            </div>
                            <small id="name_feedback" class="text-muted">Gunakan <b>underscore (_)</b> atau <b>dash (-)</b> sebagai pengganti spasi.</small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Jumlah Pengguna (Shared Users)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                </div>
                                <input type="number" name="shared" class="form-control" value="1" min="1" required>
                            </div>
                            <small class="text-muted">Berapa HP yang bisa pakai 1 akun bersamaan?</small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Limit Kecepatan</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tachometer-alt"></i></span>
                                </div>
                                <input type="text" name="limit" class="form-control" placeholder="Upload/Download (Contoh: 1M/2M)" required>
                            </div>
                            <small class="text-muted">Gunakan satuan <strong>M</strong>. Contoh: 1M/1M</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= BASEURL; ?>/hotspot" class="btn btn-light text-muted border">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 shadow">
                                Simpan Paket <i class="fas fa-save ml-1"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <p class="text-center mt-4 text-muted small">© 2026 PotMan - Hotspot Management</p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.min.js"></script>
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