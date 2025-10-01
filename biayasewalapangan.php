<!DOCTYPE html>
<html>
<head>
    <title>Program Biaya Sewa Lapangan Olahraga</title>
</head>
<body>
    <h2>Form Sewa Lapangan Olahraga</h2>
    <form method="POST">
        <label>Nama Penyewa:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Lapangan:</label><br>
        <select name="lapangan" required>
            <option value="Futsal">Futsal (Rp 100.000/jam)</option>
            <option value="Basket">Basket (Rp 80.000/jam)</option>
            <option value="Badminton">Badminton (Rp 50.000/jam)</option>
        </select><br><br>

        <label>Lama Sewa (jam):</label><br>
        <input type="number" name="jam" min="1" required><br><br>

        <input type="submit" name="sewa" value="Hitung Biaya Sewa">
    </form>

    <?php
    if (isset($_POST['sewa'])) {
        $nama = $_POST['nama'];
        $lapangan = $_POST['lapangan'];
        $jam = (int)$_POST['jam'];

        if ($lapangan == "Futsal") {
            $tarif = 100000;
        } elseif ($lapangan == "Basket") {
            $tarif = 80000;
        } elseif ($lapangan == "Badminton") {
            $tarif = 50000;
        } else {
            echo "<p style='color:red;'>Jenis lapangan tidak valid!</p>";
            exit;
        }

        $total = $tarif * $jam;

        $diskon = 0;
        if ($jam >= 5) {
            $diskon = 0.20;
        } elseif ($jam >= 3) {
            $diskon = 0.10;
        }

        $potongan = $total * $diskon;
        $totalBayar = $total - $potongan;

        echo "<h3>Nota Sewa Lapangan</h3>";
        echo "<pre>";
        echo "Nama Penyewa   : $nama\n";
        echo "Jenis Lapangan : $lapangan\n";
        echo "Tarif per Jam  : Rp " . number_format($tarif, 0, ',', '.') . "\n";
        echo "Lama Sewa      : $jam jam\n";
        echo "Total Tarif    : Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "Diskon         : " . ($diskon * 100) . "%\n";
        echo "Potongan Harga : Rp " . number_format($potongan, 0, ',', '.') . "\n";
        echo "Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
        echo "</pre>";
    }
    ?>
</body>
</html>
