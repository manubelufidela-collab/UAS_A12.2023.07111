<?php include "koneksi.php"; ?>

<h2>Data Promo</h2>
<link rel="stylesheet" href="css/style4.css">
<a href="tambahData.php" class="btn-tambah">+ Tambah Data</a>

<header>
    <div class="logo">🐾 Happy Paws</div>
    <nav>
        <a href="index.php">Beranda</a> | 
        <a href="tambahProduk.php" class="active">CRUD Produk</a> | 
        <a href="promo.php">Promo</a>
    </nav>
</header>

<table>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Gambar</th>
        <th>Diskon</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM promo");

while ($row = mysqli_fetch_assoc($query)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_produk']; ?></td>

    <!-- INI BAGIAN PENTING -->
    <td>
        <img src="asset/<?= $row['gambar']; ?>" width="100">
    </td>

    <td><?= $row['harga_promo']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="hapusData.php?id=<?= $row['id']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
