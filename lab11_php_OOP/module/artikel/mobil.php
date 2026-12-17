<?php
class Mobil
{
    private string $warna;
    private string $merk;
    private int $harga;

    public function __construct(string $warna = "Biru", string $merk = "BMW", int $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo(): string
    {
        return "Merk: " . htmlspecialchars($this->merk) . "<br>"
            . "Warna: " . htmlspecialchars($this->warna) . "<br>"
            . "Harga: Rp " . number_format($this->harga, 0, ",", ".");
    }
}
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<h3>Mobil pertama</h3><p><?= $mobilA->tampilkanInfo() ?></p>
<?php $mobilA->gantiWarna("Merah"); ?>
<h3>Mobil pertama setelah ganti warna</h3><p><?= $mobilA->tampilkanInfo() ?></p>
<h3>Mobil kedua</h3><p><?= $mobilB->tampilkanInfo() ?></p>
