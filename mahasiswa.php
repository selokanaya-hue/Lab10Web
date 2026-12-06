<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$m1 = new Mahasiswa("312510086", "Kanaya Tabitha Sely Selovena", "Teknik Informatika");
$m2 = new Mahasiswa("312510001", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312510002", "Siti Aminah", "Teknik Informatika");

echo "<h3>Data awal</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();

$m2->ubahProgramStudi("Teknik Komputer"); // hanya $m2 yang berubah
echo "<h3>Setelah \$m2 diubah</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();
