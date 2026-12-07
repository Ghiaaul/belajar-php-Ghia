<?php

class mobilBalap {

    public $merk;

    protected $kecepatan;

    private $warna;

    public static $jumlah_mobil = 0;

    public function __construct($merk, $kecepatan, $warna) {

        $this->merk = $merk;
        $this->kecepatan = $kecepatan;
        $this->warna = $warna;

        self::$jumlah_mobil++;

        echo "mobil {$this->merk} berhasil dibuat.<br>";
    }

    public function __destruct() {

        echo "Objek mobil {$this->merk} telah dihapus.<br>";
    }

    public function tancapGas() {

        echo $this->merk . " ngebut " . $this->kecepatan . "<br>";
    }

    public function tampilkanData() {

        echo "merk: " . $this->merk . "<br>";
        echo "kecepatan: " . $this->kecepatan . "<br>";
        echo "warna: " . $this->warna . "<br>";
    }

    public static function getJumlahMobil() {

        return self::$jumlah_mobil;
    }
}

class BMW extends mobilBalap {

    public function tampilkanInfoBMW() {

        echo "<b>Informasi BMW</b><br>";

        echo "Merk: " . $this->merk . "<br>";

        echo "Kecepatan: " . $this->kecepatan . "<br>";

        $this->tancapGas();
    }
}

$BMW = new BMW("BMW M4", 260, "Hijau");

$Ferrari = new mobilBalap("Ferrari", 240, "Merah");
$Toyota = new mobilBalap("Toyota", 220, "Silver");
$Lambourghini = new mobilBalap("Lambourghini", 250, "Hitam");

echo "<hr>";

$BMW->tampilkanInfoBMW();

echo "<hr>";

$Ferrari->tancapGas();
$Toyota->tancapGas();
$Lambourghini->tancapGas();

echo "<hr>";

echo "Nama mobil: " . $BMW->merk . "<br>";

echo "<hr>";

echo "Total mobil yang balapan: "
    . mobilBalap::getJumlahMobil() . " buah.<br>";

echo "<hr>";

unset($BMW);

if (isset($BMW)) {

    echo "Objek masih ada di memori.<br>";

} else {

    echo "Objek BMW sudah tidak ada di memori.<br>";
}

?>