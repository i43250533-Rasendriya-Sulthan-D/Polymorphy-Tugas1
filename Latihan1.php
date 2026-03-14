<?php

abstract class BangunDatar {
    abstract public function hitungLuas();
}

class Persegi extends BangunDatar {
    private $sisi;
    public function __construct($sisi) { $this->sisi = $sisi; }
    public function hitungLuas() {
        echo "Luas Persegi: " . ($this->sisi * $this->sisi) . "\n";
    }
}

class Lingkaran extends BangunDatar {
    private $r;
    public function __construct($r) { $this->r = $r; }
    public function hitungLuas() {
        echo "Luas Lingkaran: " . (3.14 * $this->r * $this->r) . "\n";
    }
}

class Segitiga extends BangunDatar {
    private $alas, $tinggi;
    public function __construct($a, $t) { $this->alas = $a; $this->tinggi = $t; }
    public function hitungLuas() {
        echo "Luas Segitiga: " . (0.5 * $this->alas * $this->tinggi) . "\n";
    }
}


$persegi = new Persegi(5);
$lingkaran = new Lingkaran(7);
$segitiga = new Segitiga(10, 5);

$persegi->hitungLuas();
$lingkaran->hitungLuas();
$segitiga->hitungLuas();