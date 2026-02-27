<?php 

class Dashboard extends Controller {
    public function index() {
        $data['judul'] = 'Halaman Dashboard';
        // Di sini kamu bisa menambahkan logic untuk statistik MikroTik nantinya
        
        $this->view('dashboard/index', $data);
    }
}