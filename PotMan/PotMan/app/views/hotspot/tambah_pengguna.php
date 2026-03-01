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
        .input-group-text { border-radius: 8px 0 0 8px; background-color: #e9ecef; }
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
                    <h5 class="mb-0"><i class="fas fa-user-plus mr-2"></i> Tambah Pengguna Hotspot</h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">Silakan masukkan detail pengguna. Server hotspot telah dikunci otomatis oleh sistem.</p>
                    
                    <form action="<?= BASEURL; ?>/hotspot/simpan_pengguna" method="POST">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Server Hotspot</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light"><i class="fas fa-server"></i></span>
                                </div>
                                <input type="text" name="server" class="form-control bg-light font-weight-bold" 
                                       value="<?= $data['default_server']; ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Username</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-user text-primary"></i></span>
                                </div>
                                <input type="text" name="username" id="user_name" class="form-control border-left-0" 
                                    placeholder="Contoh: budi_saputra" 
                                    pattern="^[a-zA-Z0-9._-]+$" 
                                    title="Username tidak boleh mengandung spasi atau karakter spesial kecuali (.), (_), dan (-)"
                                    required>
                            </div>
                            <small class="text-muted">Gunakan huruf, angka, atau simbol <b>_ . -</b> (Tanpa Spasi)</small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Password / PIN</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                </div>
                                <input type="text" name="password" id="pass_input" class="form-control border-left-0" 
                                       placeholder="Ketik atau klik acak" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-primary" type="button" style="border-radius: 0 8px 8px 0;" onclick="generatePass()">
                                        <i class="fas fa-dice"></i> Acak
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Paket Layanan</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-box"></i></span>
                                </div>
                                <select name="profile" class="form-control" required>
                                    <option value="" disabled selected>Pilih Paket...</option>
                                    <?php foreach($data['profiles'] as $p) : ?>
                                        <option value="<?= $p['name']; ?>"><?= $p['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Durasi Booking (Akses Internet)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                </div>
                                <input type="text" name="duration" class="form-control border-left-0" 
                                    placeholder="Contoh: 2h, 1d, atau 30m" 
                                    pattern="^[0-9]+[hdm]$" 
                                    title="Gunakan format angka diikuti huruf: h (jam), d (hari), atau m (menit). Contoh: 2h" 
                                    required>
                            </div>
                        </div>

                        <hr>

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

<script>
function generatePass() {
    const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    let code = "";
    for (let i = 0; i < 6; i++) {
        code += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('pass_input').value = code;
}
</script>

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

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>