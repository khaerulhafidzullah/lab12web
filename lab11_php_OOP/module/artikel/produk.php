<?php
class Produk
{
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga(int $harga): void
    {
        $this->harga = max(0, $harga);
    }

    public function tambahStok(int $jumlah): void
    {
        $this->stok += max(0, $jumlah);
    }

    public function tampilkanInfo(): string
    {
        return htmlspecialchars($this->kode) . " - " . htmlspecialchars($this->nama)
            . " | Rp " . number_format($this->harga, 0, ",", ".")
            . " | Stok: " . $this->stok;
    }
}
$produk = new Produk("P001", "Laptop", 8500000, 10);
$produk->ubahHarga(9000000);
$produk->tambahStok(5);
?>
<p><?= $produk->tampilkanInfo() ?></p>
