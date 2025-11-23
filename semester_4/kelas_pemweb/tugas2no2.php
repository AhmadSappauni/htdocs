<?php
// class buah {
//     public $nama;
//     public $rasa;
//     public $warna;

//     public function __construct($nama, $rasa, $warna){
//         $this->nama = $nama;
//         $this->rasa = $rasa;
//         $this->warna = $warna;
//     }

//     function informasi(){
//         echo "Buah ini bernama ".$this->nama." dan memiliki rasa ".$this->rasa." serta memiliki warna ".$this->warna;
//     }
// }

// class anggur extends buah {
//     public function pesan(){
//         echo "Saya juga buah <br>";
//     }
// }

// $Anggur = new anggur("Anggur","Asam","Ungu");
// $Anggur->pesan();
// $Anggur->informasi();

// abstract class buah {
//     public $nama;
//     public $rasa;
//     public $warna;

//     public function __construct($nama, $rasa, $warna){
//         $this->nama = $nama;
//         $this->rasa = $rasa;
//         $this->warna = $warna;
//     }

//     abstract public function informasi() : string;
// }

// class anggur extends buah {
//     public function informasi() : string{
//         return "Buah ini bernama ".$this->nama." dan memiliki rasa ".$this->rasa." serta memiliki warna ".$this->warna."<br>";
//     }
// }

// $Anggur = new anggur("Anggur","Asam","Ungu");
// echo $Anggur->informasi();

// interface buah{
//     public function informasi();
// }

// class anggur implements buah {
//     public function informasi(){
//         echo "Manis";
//     }
// }
// $Anggur = new anggur();
// $Anggur->informasi();

trait buah {
    public function informasi() {
        echo "Buah Anggur itu manis ";
    }
}
trait buah2 {
    public function informasi2(){
        echo "Anggur juga bewarna ungu ";
    }
}
class anggur {
    use buah;
}
class anggur2 {
    use buah, buah2;
}
$obj = new anggur();
$obj->informasi();
echo "<br>";

$obj2 = new anggur2();
$obj2->informasi();
$obj2->informasi2();
?>