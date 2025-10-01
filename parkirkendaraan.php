<!DOCTYPE html>
<html>
<head>
    <title>Program Parkir Kendaraan</title>
</head>
<body>
    <h2>Form Parkir Kendaraan</h2>
    <form method="POST">
        <label>Plat Nomor Kendaraan:</label><br>
        <input type="text" name="plat" required><br><br>

        <label>Jenis Kendaraan:</label><br>
        <select name="jenis" required>
            <option value="Motor">Motor (Rp 2.000/jam)</option>
            <option value="Mobil">Mobil (Rp 5.000/jam)</option>
            <option value="Bus">Bus (Rp 10.000/jam)</option>
        </select><br><br>

        <label>Lama Parkir (jam):</label><br>
        <input type="number" name="lama" min="1" required><br><br>

        <input type="submit" name="hitung" value="Cetak Karcis">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $plat = $_POST['plat'];
        $jenis = $_POST['jenis'];
        $lama = (int)$_POST['lama'];

        $tarif = [
            "Motor" => 2000,
            "Mobil" => 5000,
            "Bus" => 10000
        ];

        if (!isset($tarif[$jenis])) {
            echo "<p style='color:red;'>Jenis kendaraan tidak valid!</p>";
            exit;
        }

        $tarifPerJam = $tarif[$jenis];
        $total = $tarifPerJam * $lama;

        $diskon = 0;
        if ($lama > 10) {
            $diskon = 0.10;
        }

        $potongan = $total * $diskon;
        $totalBayar = $total - $potongan;

        echo "<h3>Karcis Parkir</h3>";
        echo "<pre>";
        echo "Plat Nomor     : $plat\n";
        echo "Jenis Kendaraan: $jenis\n";
        echo "Tarif per Jam  : Rp " . number_format($tarifPerJam, 0, ',', '.') . "\n";
        echo "Lama Parkir    : $lama jam\n";
        echo "Total Tarif    : Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "Diskon         : " . ($diskon * 100) . "%\n";
        echo "Potongan       : Rp " . number_format($potongan, 0, ',', '.') . "\n";
        echo "Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
        echo "</pre>";
    }
    ?>
</body>
</html>
