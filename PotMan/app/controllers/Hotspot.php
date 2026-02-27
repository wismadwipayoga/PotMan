<?php
class Hotspot extends Controller {

    // FUNTION PENGGUNA
    public function index() {
        $data['judul'] = 'User Hotspot';
        $data['users'] = $this->model('Mikrotik')->getUsers();
        $this->view('hotspot/index', $data);
    }

    public function tambah_pengguna() {
        $data['judul'] = 'Tambah Pengguna';
        $data['profiles'] = $this->model('Mikrotik')->getProfiles();
        $this->view('hotspot/tambah_pengguna', $data);
    }

    public function simpan_pengguna() {
        if ($this->model('Mikrotik')->addUser($_POST)) {
            // Redirect ke halaman utama jika berhasil
            header('Location: ' . BASEURL . '/hotspot');
            exit;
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
        if ($this->model('Mikrotik')->addProfile($_POST)) {
            header('Location: ' . BASEURL . '/hotspot/paket_list');
            exit;
        }
    }

    public function edit_paket($name) {
        $data['judul'] = 'Edit Paket Internet';
        $data['profile'] = $this->model('Mikrotik')->getProfileByName($name);
        
        if (!$data['profile']) {
            header('Location: ' . BASEURL . '/hotspot/paket_list');
            exit;
        }
        $this->view('hotspot/edit_paket', $data);
    }

    public function update_paket() {
        if ($this->model('Mikrotik')->updateProfile($_POST)) {
            header('Location: ' . BASEURL . '/hotspot/paket_list');
            exit;
        }
    }

    public function hapus_paket($name) {
        if ($this->model('Mikrotik')->deleteProfile($name)) {
            header('Location: ' . BASEURL . '/hotspot/paket_list');
            exit;
        }
    }
}