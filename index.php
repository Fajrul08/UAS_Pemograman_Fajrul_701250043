
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Minimarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>SISTEM KASIR MINIMARKET</h3>
            <p class="mb-0">
    Selamat datang di aplikasi kasir minimarket.
</p>
<p class="small">
    Melayani transaksi dengan cepat dan mudah.
</p>
        </div>

        <div class="card-body">

            <h5>Input Data Barang</h5>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang"
                    class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Harga Barang</label>
                    <input type="number" name="harga"
                    class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Jumlah Barang</label>
                    <input type="number" name="jumlah"
                    class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">

                <div class="mb-3">
                <label>Uang Pembayaran</label>
                <input type="number" name="bayar"
                class="form-control" min="0" required>
                </div>

                    Hitung Total
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
