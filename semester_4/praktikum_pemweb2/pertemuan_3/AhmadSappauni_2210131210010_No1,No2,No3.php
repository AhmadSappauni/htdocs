<?php
// nomor 1=================================================================================================================================================================================
// class lingkaran {
//     public $jari_jari;
//     public function __construct($jari_jari)
//     {
//         $this-> jari_jari= $jari_jari;
//     }

//     function hitungluas(){
//         return 3.14*$this->jari_jari*$this->jari_jari;
//     }

// };
// $hasil = new lingkaran(7);
// echo "Luas lingkaran dengan jari-jari 7 adalah : ". $hasil->hitungluas();



// nomor 2======================================================================================================================================================================================================================
// class mahasiswa {
//     public $nama;
//     public $prodi;
//     public $nim;

//     public function __construct($nama, $prodi, $nim){
//         $this-> nama = $nama;
//         $this-> prodi = $prodi;
//         $this-> nim = $nim;
//     }

//     function perkenalan(){
//         echo "Halo, nama saya ".$this->nama." dari prodi ".$this->prodi." dengan nim ".$this->nim."<br>";
//     }
// }
// $hasil1 = new mahasiswa('apau', 'pilkom', '2210131210010');
// $hasil2 = new mahasiswa('salman', 'ipa', '2210131210090');
// $hasil3 = new mahasiswa('fadil', 'mtk', '221013121009');
// $hasil1->perkenalan();
// $hasil2->perkenalan();
// $hasil3->perkenalan();



// Nomor 3==============================================================================================================================================================================================================================
class film {
        public $judul;
        public $sutradara;
        public $genre;
        public $durasi;
        public $rating;
        public $coment;
    
        public function __construct($judul,$sutradara ,$genre, $durasi, $rating, $coment){
            $this-> judul = $judul;
            $this-> sutradara = $sutradara;
            $this-> genre = $genre;
            $this-> durasi = $durasi;
            $this-> rating = $rating;
            $this-> coment = $coment;
        }
    
        function informasiFilm(){
            echo "Judul : ".$this->judul." <br>sutradara :".$this->sutradara."<br> genre :".$this->genre."<br> durasi :".$this->durasi."<br> rating :".$this->rating."<br>".$this->judul." : ".$this->coment."<br><br>";
        }
    }
    $hasil1 = new film('pirate of caribian', 'apau', 'horor', '2 jam', '8', 'Film ini membuat saya kejang kejang');
    $hasil2 = new film('marvel', 'salman', 'fantasi', '3 jam', '7', 'Film ini membuat saya memikirkan laprak kebanyakan');
    $hasil3 = new film('kkn desa bejoget', 'fadil', 'horor', '4 jam', '9', 'Film ini membuat saya semoga ka asprak sehat selalu');
    $hasil1->informasiFilm();
    $hasil2->informasiFilm();
    $hasil3->informasiFilm();
?>