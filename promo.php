<?php
include "koneksi.php";

/* =======================
   PROSES SIMPAN DATA
======================= */
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $awal  = $_POST['harga_awal'];
    $promo = $_POST['harga_promo'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "asset/" . $gambar);
    } else {
        $gambar = "default.png";
    }

    mysqli_query($koneksi, "
        INSERT INTO promo (nama_produk, harga_awal, harga_promo, gambar)
        VALUES ('$nama', '$awal', '$promo', '$gambar')
    ");
}

/* =======================
   AMBIL DATA PROMO
======================= */
$data = mysqli_query($koneksi, "SELECT * FROM promo ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Happy Paws Petshop</title>
    <link rel="stylesheet" href="css/style4.css">
</head>
<body>

<header>
    <div class="logo">🐾 Happy Paws</div>
    <nav id="nav-menu">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="promo.php" class="active">Promo</a></li>
            <li><a href="#tambahData.php">Tambah Produk</a></li>
        </ul>
    </nav>
</header>

<!-- =======================
     FORM TAMBAH PROMO
======================= -->
<section id="tambah" class="promo">
    <h2>Tambah Promo</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_produk" placeholder="Nama Produk" required><br><br>
        <input type="number" name="harga_awal" placeholder="Harga Awal" required><br><br>
        <input type="number" name="harga_promo" placeholder="Harga Promo" required><br><br>
        <input type="file" name="gambar"><br><br>
        <button type="submit" name="simpan">Simpan Promo</button>
    </form>
</section>

<!-- =======================
     TAMPIL DATA PROMO
======================= -->
<section class="promo">
    <h1>Promo Special Bulan Ini 🐶</h1>

    <div class="promo-items">
        <?php if (mysqli_num_rows($data) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <div class="promo-card">
                    <img src="asset/<?= $row['gambar'] ?: 'default.png'; ?>">
                    <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
                    <p>
                        <del>Rp <?= number_format($row['harga_awal']); ?></del>
                        →
                        <strong>Rp <?= number_format($row['harga_promo']); ?></strong>
                    </p>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
</section>

<footer>
    <p>© 2025 Happy Paws Petshop | Semua Hak Dilindungi</p>
</footer>
    <p>NAMA: SESILIA FIDELA MANUBELU</p>
    <P>NIM : A12.2023.07111</P>
</body>
</html>
