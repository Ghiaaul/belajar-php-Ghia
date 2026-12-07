<?php
class MobilBalap {
    public $Bensin;
    public $Kecepatan;
    public $Warna;

    public function rem($rem) {
        return $rem;
    }

    public function gantiOli($gantiOli) {
        return $gantiOli;
    }

    public function tancapGas($tancapGas) {
        return $tancapGas;
    }
}

$mobilMerah = new MobilBalap;

$mobilMerah->Bensin = 50;
$mobilMerah->Kecepatan = 0;
$mobilMerah->Warna = "merah";

echo $mobilMerah->rem("rem gigi");
echo "<br>";

echo $mobilMerah->gantiOli("Gard an");
echo "<br>";

echo $mobilMerah->tancapGas("maju");
?>