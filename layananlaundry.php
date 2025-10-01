<!DOCTYPE html>
<html>
<head>
    <title>Program Layanan Laundry</title>
</head>
<body>
    <h2>Form Layanan Laundry</h2>
    <form method="POST">
        <label>Nama Pelanggan:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Layanan:</label><br>
        <select name="layanan" required>
            <option value="Laundry Kiloan">Laundry Kiloan (Rp 7.000/kg)</option>
            <option value="Laundry Express">Laundry Express (Rp 10.000/kg)</option>
            <option value="Laundry Satuan">Laundry Satuan (Rp 5.000/pcs)</option>
        </select><br><br>

        <label>Jumlah (kg atau pcs):</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <input type="submit" name="proses" value="Proses Laundry">
    </form>

    <?php
    if (isset($_POST['proses'])) {
        $nama = $_POST['nama'];
        $layanan = $_POST['layanan'];
        $jumlah = (int)$_POST['jumlah'];

        if ($layanan == "Laundry Kiloan") {
            $tarif = 7000;
        } elseif ($layanan == "Laundry Express") {
            $tarif = 10000;
        } elseif ($layanan == "Laundry Satuan") {
            $tarif = 5000;
        } else {
            echo "<p style='color:red;'>Jenis layanan tidak valid!</p>";
            exit;
        }

        $total = $tarif * $jumlah;

        $diskon = 0;
        if ($layanan != "Laundry Satuan") {
            if ($jumlah >= 10) {
                $diskon = 0.20;
            } elseif ($jumlah >= 5) {
                $diskon = 0.10;
            }
        }

        $potongan = $total * $diskon;
        $totalBayar = $total - $potongan;

        $satuan = ($layanan == "Laundry Satuan") ? "pcs" : "kg";

        echo "<h3>Struk Layanan Laundry</h3>";
        echo "<pre>";
        echo "Nama Pelanggan : $nama\n";
        echo "Jenis Layanan  : $layanan\n";
        echo "Tarif          : Rp " . number_format($tarif, 0, ',', '.') . " / $satuan\n";
        echo "Jumlah         : $jumlah $satuan\n";
        echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "Diskon         : " . ($diskon * 100) . "%\n";
        echo "Potongan       : Rp " . number_format($potongan, 0, ',', '.') . "\n";
        echo "Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
        echo "</pre>";
    }
    ?>
</body>
</html>
