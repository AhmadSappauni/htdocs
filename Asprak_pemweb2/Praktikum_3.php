<?php
// No 1
// class Univ{
//     protected $kampus, $akreditasi;

//     public function __construct($kampus, $akreditasi){
//         $this->kampus = $kampus;
//         $this->akreditasi = $akreditasi;
//     }

//     public function getInfo(){
//         return "Kampus :{$this->kampus}, <br>Akreditasi :{$this->akreditasi} ";
//     }
// }

// class Mahasiswa extends Univ{
//     private $nama, $nim, $prodi, $matkul;

//     public function __construct($kampus, $akreditasi, $nama, $nim, $prodi, $matkul){
//         parent::__construct($kampus, $akreditasi);
//         $this->nama = $nama;
//         $this->nim = $nim;
//         $this->prodi = $prodi;
//         $this->matkul = $matkul;
//     }

//     public function tampilkan(){
//         return parent::getInfo()."<br> Nama : {$this->nama}<br> NIM : {$this->nim}<br> Prodi : {$this->prodi}<br> Mata Kuliah : {$this->matkul}";
//     }
// }

// $mahasiswa1 = new Mahasiswa("ULM", "C", "Ahmad", "2210131210010", "Pendidikan Komputer", "Pemrograman Web 2");
// echo $mahasiswa1->tampilkan();

//No 2.

trait InformasiTambahan {
    private $deskripsi;

    public function setDeskripsi($deskripsi) {
        $this->deskripsi = $deskripsi;
    }

    public function getDeskripsi() {
        return "<br>Deskripsi: {$this->deskripsi}";
    }
}

class Perpustakaan {
    private $namaPerpus, $alamat;

    public function __construct($namaPerpus, $alamat) {
        $this->namaPerpus = $namaPerpus;
        $this->alamat = $alamat;
    }

    public function showAdress() {
        return "Perpustakaan: {$this->namaPerpus}<br>Alamat: {$this->alamat}";
    }
}

class Buku extends Perpustakaan {
    use InformasiTambahan;

    private $judul, $pengarang, $tahunterbit, $genre;

    public function __construct($namaPerpus, $alamat, $judul, $pengarang, $tahunterbit, $genre) {
        parent::__construct($namaPerpus, $alamat);
        $this->judul = $judul;
        $this->pengarang = $pengarang;
        $this->tahunterbit = $tahunterbit;
        $this->genre = $genre;
    }

    public function showInfo() {
        return parent::showAdress()."<br>Judul: {$this->judul}<br>Pengarang: {$this->pengarang}<br>Tahun Terbit: {$this->tahunterbit}<br>Genre: {$this->genre}" . $this->getDeskripsi();
    }
}

class Berkas extends Perpustakaan {
    use InformasiTambahan;

    private $namaBerkas, $tanggalBerkas, $namaPemilik;

    public function __construct($namaPerpus, $alamat, $namaBerkas, $tanggalBerkas, $namaPemilik) {
        parent::__construct($namaPerpus, $alamat);
        $this->namaBerkas = $namaBerkas;
        $this->tanggalBerkas = $tanggalBerkas;
        $this->namaPemilik = $namaPemilik;
    }

    public function showInfo() {
        return parent::showAdress()."<br>Nama Berkas: {$this->namaBerkas}<br>Tanggal Berkas: {$this->tanggalBerkas}<br>Pemilik: {$this->namaPemilik}" . $this->getDeskripsi();
    }
}

// Membuat objek buku dan berkas
$buku = new Buku("Perpustakaan ULM", "Jl. Jend. Sudirman No. 1", "Penciptaan Masa Depan", "Mahendra Rahman", "2019", "Ilmu Komputer");
$berkas = new Berkas("Perpustakaan ULM", "Jl. Jend. Sudirman No. 1", "Karya Seni Dasar", "2020-01-01", "Sofia Hartati");

// Menambahkan deskripsi menggunakan trait
$buku->setDeskripsi("Buku ini membahas inovasi teknologi di masa depan.");
$berkas->setDeskripsi("Berkas ini berisi kumpulan karya seni mahasiswa.");

// Menampilkan informasi
echo $buku->showInfo()."<br><br>";
echo $berkas->showInfo();
?>

