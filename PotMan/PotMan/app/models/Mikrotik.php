<?php

class Mikrotik {
    private $api;

    public function __construct() {
        require_once '../lib/routeros_api.class.php';
        $this->api = new RouterosAPI();
    }

    // Fungsi buka koneksi (Manual Control untuk Setup)
    public function openConnection() {
        return $this->api->connect(HOST, USER, PASS);
    }

    // Fungsi tutup koneksi (Manual Control untuk Setup)
    public function closeConnection() {
        $this->api->disconnect();
    }

    /**
     * Mengambil interface yang BELUM digunakan oleh Hotspot
     */
    public function getAvailableInterfaces() {
        if ($this->openConnection()) {
            // 1. Ambil semua interface (ether & vlan)
            $ethers = $this->api->comm("/interface/print", ["?type" => "ether"]);
            $vlans = $this->api->comm("/interface/vlan/print");
            $allInterfaces = array_merge($ethers, $vlans);

            // 2. Ambil daftar interface yang SUDAH digunakan di Hotspot Server
            $usedHotspots = $this->api->comm("/ip/hotspot/print");
            $usedNames = array_column($usedHotspots, 'interface');

            // 3. Filter: Hanya ambil yang namanya tidak ada di daftar $usedNames
            $available = [];
            foreach ($allInterfaces as $if) {
                if (!in_array($if['name'], $usedNames)) {
                    $available[] = $if;
                }
            }

            $this->closeConnection();
            return $available;
        }
        return [];
    }

    /**
     * Setup Network & Rename Interface
     */
    public function setupNetwork($interface, $full_ip) {
        list($ip_only, $prefix) = explode('/', $full_ip);

        // --- PROSES RENAME INTERFACE ---
        // Kita ubah namanya menjadi "namaasli-hotspot"
        $newName = $interface . "-hotspot";
        $this->api->comm("/interface/set", [
            "numbers" => $interface,
            "name"    => $newName
        ]);
        
        // Gunakan nama baru untuk langkah selanjutnya
        $targetInterface = $newName;

        // Logika Network & Pool (Bitwise)
        $mask = ~((1 << (32 - $prefix)) - 1);
        $network = long2ip(ip2long($ip_only) & $mask);
        $start_pool = long2ip(ip2long($network) + 10);
        $end_pool   = long2ip((ip2long($network) | (~$mask)) - 2);
        $pool_range = $start_pool . "-" . $end_pool;
        
        // 1. Add IP Address ke Interface baru
        $this->api->comm("/ip/address/add", [
            "address"   => $full_ip,
            "interface" => $targetInterface
        ]);

        // 2. Add Pool
        $this->api->comm("/ip/pool/add", [
            "name"   => "pool-" . $targetInterface,
            "ranges" => $pool_range
        ]);

        // 3. DHCP Server
        $this->api->comm("/ip/dhcp-server/add", [
            "name"         => "dhcp-" . $targetInterface,
            "interface"    => $targetInterface,
            "address-pool" => "pool-" . $targetInterface,
            "disabled"     => "no"
        ]);

        // 4. DHCP Network
        $this->api->comm("/ip/dhcp-server/network/add", [
            "address"    => $network . "/" . $prefix,
            "gateway"    => $ip_only,
            "dns-server" => $ip_only . ",8.8.8.8"
        ]);
        
        return $targetInterface; // Mengembalikan nama baru agar digunakan di Hotspot Server
    }

    // Fungsi setup hotspot server dan profile
    public function setupHotspotServer($interface, $ip_gateway, $dnsName) {
        // Karena input dari form mengandung prefix, kita ambil IP-nya saja untuk hotspot-address
        $ip_only = explode('/', $ip_gateway)[0];

        // 1. Server Profile
        $this->api->comm("/ip/hotspot/profile/add", [
            "name"             => "hsprof-" . $interface,
            "hotspot-address"  => $ip_only,
            "dns-name"         => $dnsName,
            "login-by"         => "http-chap,cookie"
        ]);

        // 2. Hotspot Server
        $this->api->comm("/ip/hotspot/add", [
            "name"         => "hotspot-pitaloka-" . $interface,
            "interface"    => $interface,
            "address-pool" => "pool-" . $interface,
            "profile"      => "hsprof-" . $interface,
            "disabled"     => "no"
        ]);
        return true;
    }

    private function formatDuration($duration) {
        $val = intval($duration);
        $unit = substr($duration, -1);
        
        if ($unit == 'h') return sprintf('%02d:00:00', $val);
        if ($unit == 'd') return sprintf('%d 00:00:00', $val);
        if ($unit == 'm') return sprintf('00:%02d:00', $val);
        
        return $duration; 
    }

    public function getHotspotServer() {
        if ($this->openConnection()) {
            $data = $this->api->comm('/ip/hotspot/print');
            $this->api->disconnect();
            return $data;
        }
        return [];
    }
    
    // Fungsi setup user dan profile
    public function getUsers() {
        if ($this->openConnection()) {
            $data = $this->api->comm('/ip/hotspot/user/print');
            $this->api->disconnect();
            return $data;
        }
        return [];
    }

    public function getUserByName($name) {
        if ($this->openConnection()) {
            $user = $this->api->comm("/ip/hotspot/user/print", ["?name" => $name]);
            $this->api->disconnect();
            return $user[0] ?? null;
        }
        return null;
    }

    public function addUser($data) {
        if ($this->openConnection()) {
            $password = (!empty($data['password'])) ? $data['password'] : $data['username'];
            
            $limit_uptime = (isset($data['duration'])) ? $this->formatDuration($data['duration']) : "";

            $this->api->comm("/ip/hotspot/user/add", [
                "server"       => $data['server'],
                "name"         => $data['username'],
                "password"     => $password,
                "profile"      => $data['profile'],
                "limit-uptime" => $limit_uptime,
                "comment"      => "Booking: " . ($data['duration'] ?? 'Custom') . " - PotMan"
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    public function deleteUser($name) {
        if ($this->openConnection()) {
            $this->api->comm("/ip/hotspot/user/remove", ["numbers" => $name]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    public function updateUser($data) {
        if ($this->openConnection()) {
            $this->api->comm("/ip/hotspot/user/set", [
                "numbers"  => $data['old_name'],
                "name"     => $data['username'],
                "password" => $data['password'],
                "profile"  => $data['profile']
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    public function getProfiles() {
        if ($this->openConnection()) {
            $profiles = $this->api->comm("/ip/hotspot/user/profile/print");
            $this->api->disconnect();
            return $profiles;
        }
        return [];
    }

    public function addProfile($data) {
        if ($this->openConnection()) {
            $onLogoutScript = ":if (\$uptime = \$\"limit-uptime\") { /ip hotspot user remove [find name=\$user] }";

            $this->api->comm("/ip/hotspot/user/profile/add", [
                "name"               => $data['name'],
                "rate-limit"         => $data['limit'],
                "shared-users"       => $data['shared'],
                "status-autorefresh" => "1m",
                "on-logout"          => $onLogoutScript
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    public function getProfileByName($name) {
        if ($this->openConnection()) {
            $profile = $this->api->comm("/ip/hotspot/user/profile/print", ["?name" => $name]);
            $this->api->disconnect();
            return $profile[0] ?? null;
        }
        return null;
    }

    public function deleteProfile($name) {
        if ($this->openConnection()) {
            $this->api->comm("/ip/hotspot/user/profile/remove", ["numbers" => $name]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    public function updateProfile($data) {
        if ($this->openConnection()) {
            $this->api->comm("/ip/hotspot/user/profile/set", [
                "numbers"      => $data['old_name'],
                "name"         => $data['name'],
                "shared-users" => $data['shared'],
                "rate-limit"   => $data['limit']
            ]);
            $this->api->disconnect();
            return true;
        }
        return false;
    }

    public function getSystemIdentity() {
        if ($this->openConnection()) {
            $data = $this->api->comm('/system/identity/print');
            $this->api->disconnect();
            // Mengembalikan nama router, defaultnya 'MikroTik' jika tidak ditemukan
            return $data['name'] ?? 'MikroTik';
        }
        return 'Offline';
    }
}