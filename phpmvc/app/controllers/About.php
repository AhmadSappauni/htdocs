<?php 
class About extends Controller{
    public function index(){
        $data['judul'] = 'About';

        $this->view('templates/header', $data);
        $this->view('about/index');
        $this->view('templates/footer');
    }

    public function page($nama = 'Sappauni', $nim = '2210100'){
        $data['nama'] = $nama;
        $data['nim'] = $nim;
        $data['judul'] = 'page';

        $this->view('templates/header', $data);
        $this->view('about/page', $data);
        $this->view('templates/footer');

    }
}



