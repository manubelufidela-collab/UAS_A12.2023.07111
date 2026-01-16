<?php
include "koneksi.php";

/* =======================
   PROSES TAMBAH PRODUK
======================= */
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];

    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        move_uploaded_file($tmp, "asset/" . $gambar);
    } else {
        $gambar = "default.png";
    }

    mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, gambar) VALUES ('$nama', '$harga', '$gambar')");
    header("Location: tambahProduk.php");
    exit;
}

/* =======================
   PROSES HAPUS PRODUK
======================= */
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = $id_hapus"));
    if ($row && $row['gambar'] != "default.png") {
        unlink("asset/" . $row['gambar']);
    }
    mysqli_query($koneksi, "DELETE FROM produk WHERE id = $id_hapus");
    header("Location: tambahProduk.php");
    exit;
}

/* =======================
   PROSES EDIT PRODUK
======================= */
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $data_edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id_edit"));
}

if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];

    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "asset/" . $gambar);
        $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = $id"));
        if ($row['gambar'] != "default.png") unlink("asset/" . $row['gambar']);
        mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga='$harga', gambar='$gambar' WHERE id=$id");
    } else {
        mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga='$harga' WHERE id=$id");
    }

    header("Location: tambahProduk.php");
    exit;
}

/* =======================
   AMBIL DATA PRODUK
======================= */
$dataProduk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Produk - Happy Paws</title>
<link rel="stylesheet" href="css/style4.css">
<style>
body { font-family: Arial, sans-serif; padding: 20px; }
header { margin-bottom: 20px; }
nav a { margin-right: 15px; text-decoration: none; color: #e76f51; }
nav a.active { font-weight: bold; color: #f4a261; }

form { margin-bottom: 30px; }
input, button { padding: 8px; margin: 5px 0; }
button { background-color: #f4a261; color: white; border: none; cursor: pointer; }
button:hover { background-color: #e76f51; }

.product-container { display: flex; flex-wrap: wrap; gap: 20px; }
.product-card { border: 1px solid #ddd; border-radius: 8px; padding: 10px; width: 200px; text-align: center; }
.product-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 5px; }
.product-card h3 { font-size: 1.1em; margin: 10px 0; }
.product-card p { margin: 5px 0; }
.card-actions { margin-top: 10px; }
.card-actions a { margin: 0 5px; font-size: 0.9em; color: #e76f51; text-decoration: none; }
.card-actions a:hover { color: #f4a261; }
</style>
</head>
<body>

<header>
    <div class="logo">🐾 Happy Paws</div>
    <nav>
        <a href="index.php">Beranda</a> | 
        <a href="tambahProduk.php" class="active">CRUD Produk</a> | 
        <a href="promo.php">Promo</a>
    </nav>
</header>

<h2><?= isset($data_edit) ? "Edit Produk" : "Tambah Produk Baru" ?></h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= isset($data_edit) ? $data_edit['id'] : '' ?>">
    <input type="text" name="nama_produk" placeholder="Nama Produk" required value="<?= isset($data_edit) ? htmlspecialchars($data_edit['nama_produk']) : '' ?>"><br>
    <input type="number" name="harga" placeholder="Harga Produk" required value="<?= isset($data_edit) ? $data_edit['harga'] : '' ?>"><br>
    <input type="file" name="gambar"><br>
    <button type="submit" name="<?= isset($data_edit) ? 'update' : 'simpan' ?>">
        <?= isset($data_edit) ? 'Update Produk' : 'Simpan Produk' ?>
    </button>
</form>

<h2>Daftar Produk</h2>
<div class="product-container">
<?php while ($row = mysqli_fetch_assoc($dataProduk)) { ?>
    <div class="product-card">
        <img src="asset/<?= $row['gambar']; ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
        <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
        <p>Rp <?= number_format($row['harga']); ?></p>
        <div class="card-actions">
            <a href="tambahProduk.php?edit=<?= $row['id']; ?>">Edit</a> | 
            <a href="tambahProduk.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
        </div>
    </div>
<?php } ?>
</div>

</body>
</html>
