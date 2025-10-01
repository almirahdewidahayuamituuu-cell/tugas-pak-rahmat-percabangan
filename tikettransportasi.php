<!DOCTYPE html>
<html>
<head>
    <title>Program Pemesanan Tiket Transportasi</title>
</head>
<body>
    <h2>Form Pemesanan Tiket Transportasi</h2>
    <form method="POST">
        <label>Nama Penumpang:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Transportasi:</label><br>
        <select name="transportasi" required>
            <option value="Kereta">Kereta</option>
            <option value="Pesawat">Pesawat</option>
            <option value="Kapal">Kapal</option>
            <option value="Bus">Bus</option>
        </select><br><br>

        <label>Jumlah Tiket:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <input type="submit" name="pesan" value="Pesan Tiket">
    </form>

    <?php
    if (isset($_POST['pesan'])) {
        $nama = $_POST['nama'];
        $jenis = $_POST['transportasi'];
        $jumlah = (int)$_POST['jumlah'];

        if ($jenis == "Kereta") {
            $harga = 100000;
        } elseif ($jenis == "Pesawat") {
            $harga = 500000;
        } elseif ($jenis == "Kapal") {
            $harga = 200000;
        } elseif ($jenis == "Bus") {
            $harga = 80000;
        } else {
            echo "<p style='color:red;'>Jenis transportasi tidak valid!</p>";
            exit;
        }

        $total = $harga * $jumlah;

        $diskon = 0;
        if ($jumlah >= 3) {
            $diskon = 0.15;
        }

        $potongan = $total * $diskon;
        $totalBayar = $total - $potongan;

        echo "<h3>Tiket Perjalanan</h3>";
        echo "<pre>";
        echo "Nama Penumpang : $nama\n";
        echo "Transportasi   : $jenis\n";
        echo "Harga Tiket    : Rp " . number_format($harga, 0, ',', '.') . "\n";
        echo "Jumlah Tiket   : $jumlah\n";
        echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "Diskon         : " . ($diskon * 100) . "%\n";
        echo "Potongan Harga : Rp " . number_format($potongan, 0, ',', '.') . "\n";
        echo "Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
        echo "</pre>";
    }
    ?>
</body>
</html>
