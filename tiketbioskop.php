<!DOCTYPE html>
<html>
<head>
    <title>Program Pemesanan Tiket Bioskop</title>
</head>
<body>
    <h2>Form Pemesanan Tiket Bioskop</h2>
    <form method="POST">
        <label>Nama Pembeli:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Film:</label><br>
        <select name="jenis" required>
            <option value="2D">2D (Rp 40.000)</option>
            <option value="3D">3D (Rp 60.000)</option>
            <option value="IMAX">IMAX (Rp 100.000)</option>
        </select><br><br>

        <label>Jumlah Tiket:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <input type="submit" name="pesan" value="Pesan Tiket">
    </form>

    <?php
    if (isset($_POST['pesan'])) {
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];
        $jumlah = (int)$_POST['jumlah'];

        $hargaFilm = [
            "2D" => 40000,
            "3D" => 60000,
            "IMAX" => 100000
        ];

        if (!isset($hargaFilm[$jenis])) {
            echo "<p style='color:red;'>Jenis film tidak valid!</p>";
            exit;
        }

        $hargaSatuan = $hargaFilm[$jenis];
        $total = $hargaSatuan * $jumlah;

        $diskon = 0;
        if ($jumlah >= 5) {
            $diskon = 0.2;
        } elseif ($jumlah >= 3) {
            $diskon = 0.1;
        }

        $potongan = $total * $diskon;
        $totalBayar = $total - $potongan;

        echo "<h3>Struk Pemesanan:</h3>";
        echo "<pre>";
        echo "Nama Pembeli : $nama\n";
        echo "Jenis Film   : $jenis\n";
        echo "Harga Satuan : Rp " . number_format($hargaSatuan, 0, ',', '.') . "\n";
        echo "Jumlah Tiket : $jumlah\n";
        echo "Total Harga  : Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "Diskon       : " . ($diskon * 100) . "%\n";
        echo "Potongan     : Rp " . number_format($potongan, 0, ',', '.') . "\n";
        echo "Total Bayar  : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
        echo "</pre>";
    }
    ?>
</body>
</html>
