<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $data['judul']; ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Selamat Datang di PotMan!</h1>
        <p>Aplikasi Management Hotspot MikroTik berbasis PHP MVC.</p>
        <hr>
        <a href="<?= BASEURL; ?>/hotspot" class="btn">Setup Hotspot</a>
        <a href="<?= BASEURL; ?>/hotspot" class="btn">Lihat Pengguna</a>
        <a href="<?= BASEURL; ?>/hotspot" class="btn">List Paket</a>
    </div>
</body>
</html>