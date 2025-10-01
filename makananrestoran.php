<!DOCTYPE html>
<html>
<head>
    <title>Program Pemesanan Makanan di Restoran</title>
</head>
<body>
    <h2>Form Pemesanan Makanan</h2>
    <form method="POST">
        <label>Nama Pelanggan:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Menu Makanan:</label><br>
        <select name="menu" required>
            <option value="Nasi Goreng">Nasi Goreng (Rp 20.000)</option>
            <option value="Mie Ayam">Mie Ayam (Rp 15.000)</option>
            <option value="Soto">Soto (Rp 18.000)</option>
            <option value="Bakso">Bakso (Rp 12.000)</option>
        </select><br><br>

        <label>Jumlah Porsi:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <input type="submit" name="pesan" value="Pesan Makanan">
    </form>

    <?php
    if (isset($_POST['pesan'])) {
        $nama = $_POST['nama'];
        $menu = $_POST['menu'];
        $jumlah = (int)$_POST['jumlah'];

        $hargaMenu = [
            "Nasi Goreng" => 20000,
            "Mie Ayam" => 15000,
            "Soto" => 18000,
            "Bakso" => 12000
        ];

        if (!isset($hargaMenu[$menu])) {
            echo "<p style='color:red;'>Menu tidak valid!</p>";
            exit;
        }

        $hargaSatuan = $hargaMenu[$menu];
        $total = $hargaSatuan * $jumlah;

        $diskon = 0;
        if ($jumlah >= 10) {
            $diskon = 0.25;
        } elseif ($jumlah >= 5) {
            $diskon = 0.15;
        }

        $potongan = $total * $diskon;
        $totalBayar = $total - $potongan;

        echo "<h3>Nota Pembelian:</h3>";
        echo "<pre>";
        echo "Nama Pelanggan : $nama\n";
        echo "Menu Makanan   : $menu\n";
        echo "Harga Satuan   : Rp " . number_format($hargaSatuan, 0, ',', '.') . "\n";
        echo "Jumlah Porsi   : $jumlah\n";
        echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "Diskon         : " . ($diskon * 100) . "%\n";
        echo "Potongan Harga : Rp " . number_format($potongan, 0, ',', '.') . "\n";
        echo "Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
        echo "</pre>";
    }
    ?>
</body>
</html>
