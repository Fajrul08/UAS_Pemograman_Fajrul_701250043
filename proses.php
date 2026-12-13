
<?php

// Memastikan halaman hanya diakses melalui form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

require_once "class/Kasir.php";

// Mengambil data dari form
$nama = trim($_POST['nama_barang'] ?? '');
$harga = $_POST['harga'] ?? 0;
$jumlah = $_POST['jumlah'] ?? 0;
$bayar = $_POST['bayar'] ?? 0;

// Validasi data
if ($nama == '' || !is_numeric($harga) ||
    !is_numeric($jumlah) || !is_numeric($bayar)) {
    die("Data tidak valid!");
}

// Memastikan jumlah barang berupa bilangan bulat
if (filter_var($jumlah, FILTER_VALIDATE_INT) === false) {
    die("Jumlah barang harus berupa bilangan bulat!");
}

if ($harga <= 0 || $jumlah <= 0 || $bayar < 0) {
    die("Harga, jumlah, atau pembayaran tidak valid!");
}

if ($harga > 100000000 || $jumlah > 10000 ||
    $bayar > 1000000000) {
    die("Nilai transaksi terlalu besar!");
}

// Membuat Object
$kasir = new Kasir($nama, $harga, $jumlah, $bayar);

// Mengolah data
$subtotal = $kasir->hitungSubtotal();
$kembalian = $kasir->hitungKembalian();
$status = $kasir->statusPembayaran();

// Menampilkan hasil
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3>HASIL TRANSAKSI KASIR</h3>
        </div>

        <div class="card-body">

            <?php
            $data = [
                "Nama Barang" => $kasir->getNamaBarang(),
                "Kategori Barang" => $kasir->kategoriBarang(),
                "Harga Barang" => "Rp " . number_format($kasir->getHarga(), 0, ',', '.'),
                "Jumlah Barang" => $kasir->getJumlah(),
                "Total Belanja" => "Rp " . number_format($subtotal, 0, ',', '.'),
                "Uang Pembayaran" => "Rp " . number_format($bayar, 0, ',', '.'),
                "Status" => $status
            ];

            foreach ($data as $label => $nilai) {
                echo "<p><strong>" . htmlspecialchars($label) .
                     ":</strong> " .
                     htmlspecialchars((string)$nilai) . "</p>";
            }
            ?>

            <?php if ($bayar >= $subtotal): ?>
                <h4 class="text-success">
                    Kembalian: Rp <?= number_format($kembalian, 0, ',', '.') ?>
                </h4>
            <?php else: ?>
                <h4 class="text-danger">
                    Kekurangan: Rp <?= number_format(abs($kembalian), 0, ',', '.') ?>
                </h4>
            <?php endif; ?>

            <a href="index.php" class="btn btn-primary mt-3">
                Transaksi Baru
            </a>

        </div>
    </div>
</div>

</body>
</html>
