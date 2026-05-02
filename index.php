<!DOCTYPE html>
<html>
<head>
    <title>Kuis 2 Web</title>
</head>
<body>

<?php
$nama_toko = "Warung Digital Unila";

function hitungTotal($harga) {
    global $nama_toko;

    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;

    echo "<h3>Selamat Datang di $nama_toko</h3>";
    echo "<p>";
    echo "Transaksi ke-$jumlah_transaksi <br>";
    echo "Harga Barang: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "</p>";
    echo "<hr>";
}

hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);
?>

</body>
</html>