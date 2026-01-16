<!DOCTYPE html>
<html>
<head>
    <title>Tambah Promo</title>
</head>
<body>

<h2>Tambah Promo</h2>

<form action="simpanData.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="nama_produk" placeholder="Nama Produk" required><br><br>
    <input type="number" name="harga_awal" placeholder="Harga Awal" required><br><br>
    <input type="number" name="harga_promo" placeholder="Harga Promo" required><br><br>
    <input type="file" name="gambar"><br><br>
    <button type="submit">Simpan</button>
</form>

</body>
</html>
