<?php
class Mikrotik {
    private $api;

    public function __construct() {
        require_once '../lib/routeros_api.class.php';
        $this->api = new RouterosAPI();
    }

    public function getUsers() {
        if ($this->api->connect(HOST, USER, PASS)) {
            $data = $this->api->comm('/ip/hotspot/user/print');
            $this->api->disconnect();
            return $data;
        }
        return [];
    }

    public function getUserByName($name) {
        if ($this->api->connect(HOST, USER, PASS)) {
            $user = $this->api->comm("/ip/hotspot/user/print", [
                "?name" => $name
            ]);
            $this->api->disconnect();
            return $user[0] ?? null;
        }
        return null;
    }

    public function addUser($data) {
        if ($this->api->connect(HOST, USER, PASS)) {
            $this->api->comm("/ip/hotspot/user/add", [
                "name"     => $data['username'],
                "password" => $data['password'],
                "profile"  => $data['profile'],
                "comment"  => "Added by PotMan"
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    // Menghapus User Berdasarkan Nama
    public function deleteUser($name) {
        if ($this->api->connect(HOST, USER, PASS)) {
            // Kita cari dulu usernya untuk memastikan, lalu hapus berdasarkan nama
            $this->api->comm("/ip/hotspot/user/remove", [
                "numbers" => $name
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    // Mengupdate User Berdasarkan Nama
    public function updateUser($data) {
        if ($this->api->connect(HOST, USER, PASS)) {
            // Di MikroTik, jika ingin mengubah data berdasarkan nama:
            $this->api->comm("/ip/hotspot/user/set", [
                "numbers"  => $data['old_name'], // Nama lama sebagai penanda
                "name"     => $data['username'], // Nama baru (bisa sama atau beda)
                "password" => $data['password'],
                "profile"  => $data['profile']
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    // Tambahan: Fungsi untuk mengambil profil agar bisa dipilih di form
    public function getProfiles() {
        if ($this->api->connect(HOST, USER, PASS)) {
            $profiles = $this->api->comm("/ip/hotspot/user/profile/print");
            $this->api->disconnect();
            return $profiles;
        }
        return [];
    }

    // Menambah User Profile Baru (Paket Internet)
    public function addProfile($data) {
        if ($this->api->connect(HOST, USER, PASS)) {
            $this->api->comm("/ip/hotspot/user/profile/add", [
                "name"          => $data['name'],
                "rate-limit"    => $data['limit'],         // Contoh: 1M/1M
                "shared-users"  => $data['shared'],        // Jumlah perangkat per user
                "status-autorefresh" => "1m"
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    // Ambil data 1 profil berdasarkan nama
    public function getProfileByName($name) {
        if ($this->api->connect(HOST, USER, PASS)) {
            $profile = $this->api->comm("/ip/hotspot/user/profile/print", [
                "?name" => $name
            ]);
            $this->api->disconnect();
            return $profile[0] ?? null;
        }
        return null;
    }

    // Hapus Profil
    public function deleteProfile($name) {
        if ($this->api->connect(HOST, USER, PASS)) {
            $this->api->comm("/ip/hotspot/user/profile/remove", [
                "numbers" => $name
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    // Update Profil
    public function updateProfile($data) {
        if ($this->api->connect(HOST, USER, PASS)) {
            $this->api->comm("/ip/hotspot/user/profile/set", [
                "numbers"       => $data['old_name'],
                "name"          => $data['name'],
                "shared-users"  => $data['shared'],
                "rate-limit"    => $data['limit']
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }
}