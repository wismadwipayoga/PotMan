<?php
class Hotspot extends Controller {

    // FUNTION PENGGUNA
    public function index() {
        $data['judul'] = 'Dashboard PotMan';
        $mikrotikModel = $this->model('Mikrotik');
        
        // Ambil Nama Router dari API
        $data['router_name'] = $mikrotikModel->getSystemIdentity();
        
        // Ambil IP/Host dari Constant di Config (misal MIKROTIK_HOST)
        // Pastikan di config.php kamu sudah mendefinisikan define('MIKROTIK_HOST', 'xxx');
        $data['router_ip'] = HOST; 

        $data['users'] = $mikrotikModel->getUsers();
        $data['profiles'] = $mikrotikModel->getProfiles();
        
        $this->view('hotspot/index', $data);
    }

    public function tambah_pengguna() {
        $data['judul'] = 'Tambah Pengguna';
        $mikrotik = $this->model('Mikrotik');
        
        $servers = $mikrotik->getHotspotServer();
        $data['default_server'] = "";
        foreach ($servers as $srv) {
            if (strpos($srv['name'], 'hotspot') !== false) {
                $data['default_server'] = $srv['name'];
                break;
            }
        }
        // Fallback jika loop tidak menemukan nama spesifik
        if(empty($data['default_server'])) $data['default_server'] = $servers[0]['name'] ?? 'all';

        $data['profiles'] = $mikrotik->getProfiles();
        
        $this->view('hotspot/tambah_pengguna', $data);
    }

    public function simpan_pengguna() {
        if (preg_match('/\s/', $name)) {
            // Jika ada spasi, kita paksa ganti atau beri pesan error
            $_POST['name'] = str_replace(' ', '_', $name);
        }
        if ($this->model('Mikrotik')->addUser($_POST)) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        } else {
            echo "Gagal menambahkan pengguna. Pastikan koneksi atau kuota user tersedia.";
        }
    }

    public function hapus_pengguna($name) {
        if ($this->model('Mikrotik')->deleteUser($name)) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
    }

    public function edit_pengguna($name) {
        $data['judul'] = 'Edit User Hotspot';
        $data['user'] = $this->model('Mikrotik')->getUserByName($name);
        $data['profiles'] = $this->model('Mikrotik')->getProfiles();
        
        if (!$data['user']) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
        
        $this->view('hotspot/edit_pengguna', $data);
    }

    public function update_pengguna() {
        if (preg_match('/\s/', $name)) {
            // Jika ada spasi, kita paksa ganti atau beri pesan error
            $_POST['name'] = str_replace(' ', '_', $name);
        }
        if ($this->model('Mikrotik')->updateUser($_POST)) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
    }

    // FUNTION PAKET
    public function paket_list() {
        $data['judul'] = 'Paket Internet';
        $data['profiles'] = $this->model('Mikrotik')->getProfiles();
        $this->view('hotspot/paket_list', $data);
    }

    public function tambah_paket() {
        $data['judul'] = 'Tambah Paket Baru';
        $this->view('hotspot/tambah_paket', $data);
    }

    public function simpan_paket() {
        $name = $_POST['name'];

        // Cek jika mengandung spasi menggunakan regex
        if (preg_match('/\s/', $name)) {
            // Jika ada spasi, kita paksa ganti atau beri pesan error
            $_POST['name'] = str_replace(' ', '_', $name);
        }

        if ($this->model('Mikrotik')->addProfile($_POST)) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
    }

    public function edit_paket($name) {
        $data['judul'] = 'Edit Paket Internet';
        $data['profile'] = $this->model('Mikrotik')->getProfileByName($name);
        
        if (!$data['profile']) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
        $this->view('hotspot/edit_paket', $data);
    }

    public function update_paket() {
        $name = $_POST['name'];

        if (preg_match('/\s/', $name)) {
            $_POST['name'] = str_replace(' ', '_', $name);
        }

        if ($this->model('Mikrotik')->updateProfile($_POST)) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
    }

    public function hapus_paket($name) {
        if ($this->model('Mikrotik')->deleteProfile($name)) {
            header('Location: ' . BASEURL . '/hotspot');
            exit;
        }
    }

    public function setup_hotspot() {
        $data['judul'] = 'Initial Setup Hotspot';
        // Gunakan fungsi filter yang baru
        $data['interfaces'] = $this->model('Mikrotik')->getAvailableInterfaces();
        
        $this->view('hotspot/setup_hotspot', $data);
    }

    public function proses_setup() {
        $mikrotik = $this->model('Mikrotik');
        
        $interface  = $_POST['interface']; 
        $ip_full    = $_POST['ip_address'];
        $dns_name   = $_POST['dns_name'];

        if ($mikrotik->openConnection()) {
            
            // setupNetwork sekarang merename dan mengembalikan nama baru (ether3-hotspot)
            $newInterfaceName = $mikrotik->setupNetwork($interface, $ip_full);

            if ($newInterfaceName) {
                // Gunakan $newInterfaceName untuk setup Hotspot
                $mikrotik->setupHotspotServer($newInterfaceName, $ip_full, $dns_name);
                
                $mikrotik->closeConnection();
                header('Location: ' . BASEURL . '/hotspot');
                exit;
            }
            
            $mikrotik->closeConnection();
        }
        header('Location: ' . BASEURL . '/hotspot');
    }
}