<?php
echo "Setiap pembelian barang lebih dari 10 maka per barang tersebut dapat potongan 5%<br>";
echo "Setiap pembelian barang lebih dari 10 gratis 1 (berlaku kelipatan)<br>";
echo "===========================================================<br>";
echo "Barang yang dibeli yaitu :<br>";

class kasir {
    public $nama_barang;
    public $harga_barang;
    public $jumlah_barang;
    public $harga_akhir = 0;

    public function __construct($nama_barang, $harga_barang, $jumlah_barang)
    {
        $this->nama = $nama_barang;
        $this->harga = $harga_barang;
        $this->jumlah = $jumlah_barang;
    }

    function jumlah_harga(){
        if ($this->jumlah >=10){
            return ($this->harga-($this->harga*5/100))*($this->jumlah);
        }else{
            return $this->harga*$this->jumlah;
        }
    }

    function output(){
        if ($this->jumlah >= 10){
            $harga_awal = $this->jumlah_harga();
            $this->harga_akhir += $harga_awal;
            echo $this->nama."(".$this->harga.") x ".$this->jumlah. " (Gratis ".(intdiv($this->jumlah, 10)).") = Rp.".$harga_awal."<br>";
        }else{
            $harga_awal = $this->jumlah_harga();
            $this->harga_akhir += $harga_awal;
            echo $this->nama."(".$this->harga.") x ".$this->jumlah. "= Rp.".$harga_awal."<br>";
        }
    }
}

$hasil1 = new kasir("Mie Goreng", 8000, 10);
$hasil2 = new kasir("Goriorio", 6000, 2);
$hasil3 = new kasir("Teh Kotak", 5000, 2);

$hasil1->output();
$hasil2->output();
$hasil3->output();

$harga_total = ($hasil1->harga_akhir+$hasil2->harga_akhir+$hasil3->harga_akhir);
$uang = 100000;
echo "Harga Total : Rp.".$harga_total."<br>";
echo "Uang Pembeli : Rp.".$uang."<br>";
echo "=========================================================== <br> Uang Kembalian : Rp.".($uang-$harga_total);
?>