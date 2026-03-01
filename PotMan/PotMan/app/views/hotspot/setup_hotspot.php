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
                    <h5 class="mb-0"><i class="fas fa-tools mr-2"></i> Hotspot Quick Setup</h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">Wizard ini akan mengonfigurasi IP, Pool, DHCP, dan Server Hotspot secara otomatis pada interface yang dipilih.</p>
                    
                    <form action="<?= BASEURL; ?>/hotspot/proses_setup" method="POST">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Interface</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-network-wired"></i></span>
                                </div>
                                <select name="interface" class="form-control" required>
                                    <option value="" disabled selected>Pilih Port...</option>
                                    <?php foreach($data['interfaces'] as $if) : ?>
                                        <option value="<?= $if['name']; ?>"><?= $if['name']; ?> (<?= $if['type']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">IP Address</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-sign-in-alt"></i></span>
                                </div>
                                <input type="text" name="ip_address" class="form-control border-left-0" 
                                    placeholder="Contoh: 192.168.10.1/24" required 
                                    pattern="^([0-9]{1,3}\.){3}[0-9]{1,3}\/([0-9]|[1-2][0-9]|3[0-2])$">
                            </div>
                            <small class="text-muted">Gunakan format standar MikroTik, misal: <strong>10.10.10.1/24</strong> atau <strong>172.16.0.1/22</strong></small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">DNS Name (Halaman Login)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                </div>
                                <input type="text" name="dns_name" class="form-control" placeholder="login.wifi" required>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= BASEURL; ?>/dashboard" class="btn btn-light text-muted border">Batal</a>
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

</body>
</html>