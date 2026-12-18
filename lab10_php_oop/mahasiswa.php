<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br>";
    }
}

$mhs1 = new Mahasiswa("312510034", "Restu Aji Prasetyo", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510021", "Eka Sari Praditya", "Teknik Informatika");
$mhs3 = new Mahasiswa("312510012", "Eka Maulana Prasetya", "Teknik Informatika");

echo "<h3>Data Awal Mahasiswa</h3>";
echo "<b>Mahasiswa 1:</b><br>"; $mhs1->tampilkanData(); echo "<br>";
echo "<b>Mahasiswa 2:</b><br>"; $mhs2->tampilkanData(); echo "<br>";
echo "<b>Mahasiswa 3:</b><br>"; $mhs3->tampilkanData(); echo "<br>";

// Mengubah prodi mahasiswa 1 saja untuk membuktikan object independen
$mhs1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Mahasiswa 1 Ubah Program Studi</h3>";
echo "<b>Mahasiswa 1:</b><br>"; $mhs1->tampilkanData(); echo "<br>";
echo "<b>Mahasiswa 2 (tetap):</b><br>"; $mhs2->tampilkanData(); echo "<br>";
echo "<b>Mahasiswa 3 (tetap):</b><br>"; $mhs3->tampilkanData();