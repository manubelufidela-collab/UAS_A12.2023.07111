<?php
include "koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM promo WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<h2>Edit Promo</h2>

<form action="prosesEdit.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $data['id']; ?>">
    <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">

    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="<?= $data['nama_produk']; ?>" required>

    <label>harga_awal</label>
    <<input type="number" name="harga_awal" value="<?= $data['harga_awal']; ?>" required>

    <label>harga_promo </label>
    <input type="number" name="harga_promo" value="<?= $data['harga_promo']; ?>" required>

    <label>Gambar Lama</label><br>
    <img src="asset<?= $data['gambar'] ?: 'default.png'; ?>" width="120"><br><br>

    <label>Ganti Gambar (opsional)</label>
    <input type="file" name="gambar">

    <button type="submit">Update</button>
</form>
