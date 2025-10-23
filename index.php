<?php
class Hewan {
   
    private $id;
    private $nama;

   
    public function __construct($id, $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function getId() {
        return $this->id;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function displayInfo() {
        return "ID: {$this->id}, Nama: {$this->nama}";
    }
}

class Mamalia extends Hewan {
    private $jenisBulu;

    public function __construct($id, $nama, $jenisBulu) {
        parent::__construct($id, $nama);
        $this->jenisBulu = $jenisBulu;
    }
    public function displayInfo() {
        return "Mamalia - " . parent::displayInfo() . ", Jenis Bulu: {$this->jenisBulu}";
    }
}

class Burung extends Hewan {
    private $panjangSayap;

    public function __construct($id, $nama, $panjangSayap) {
        parent::__construct($id, $nama);
        $this->panjangSayap = $panjangSayap;
    }

    public function displayInfo() {
        return "Burung - " . parent::displayInfo() . ", Panjang Sayap: {$this->panjangSayap} cm";
    }
}

$harimau = new Mamalia(1, "Harimau Sumatera", "Pendek Halus");
$elang = new Burung(2, "Elang Jawa", 120);

echo "<h2>Sistem Pengelolaan Hewan di Kebun Binatang</h2>";
echo "<p>" . $harimau->displayInfo() . "</p>";
echo "<p>" . $elang->displayInfo() . "</p>";
?>
