<?php
class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData(): string
    {
        return htmlspecialchars($this->nim) . " - " . htmlspecialchars($this->nama)
            . " (" . htmlspecialchars($this->programStudi) . ")";
    }

    public function ubahProgramStudi(string $programStudi): void
    {
        $this->programStudi = $programStudi;
    }
}
$mahasiswa1 = new Mahasiswa("001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("003", "Citra", "Teknik Komputer");
$mahasiswa1->ubahProgramStudi("Ilmu Komputer");
?>
<ul>
    <li><?= $mahasiswa1->tampilkanData() ?></li>
    <li><?= $mahasiswa2->tampilkanData() ?></li>
    <li><?= $mahasiswa3->tampilkanData() ?></li>
</ul>
