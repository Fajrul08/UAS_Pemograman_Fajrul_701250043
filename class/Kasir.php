
<?php

class Kasir {

    // Property dengan encapsulation
    private $namaBarang;
    private $harga;
    private $jumlah;
    private $uangBayar;

    // Constructor
    public function __construct($nama, $harga, $jumlah, $bayar) {
        $this->namaBarang = $nama;
        $this->harga = $harga;
        $this->jumlah = $jumlah;
        $this->uangBayar = $bayar;
    }

    // Method menghitung subtotal
    public function hitungSubtotal() {
        return $this->harga * $this->jumlah;
    }

    // Method menghitung kembalian
    public function hitungKembalian() {
        return $this->uangBayar - $this->hitungSubtotal();
    }

    // Method menentukan status pembayaran
    public function statusPembayaran() {
        if ($this->uangBayar < $this->hitungSubtotal()) {
            return "Pembayaran Kurang";
        } elseif ($this->uangBayar == $this->hitungSubtotal()) {
            return "Pembayaran Lunas";
        } else {
            return "Pembayaran Berhasil";
        }
    }

    // Method mendapatkan informasi barang
    public function getNamaBarang() {
        return $this->namaBarang;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function getJumlah() {
        return $this->jumlah;
    }

public function kategoriBarang() {
    switch (strtolower($this->namaBarang)) {
        case "indomie":
        case "mie sedaap":
            return "Makanan";

        case "aqua":
        case "teh pucuk":
            return "Minuman";

        case "sabun":
        case "shampoo":
            return "Perlengkapan";

        default:
            return "Barang Umum";
    }
}

}
?>
