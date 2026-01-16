<?php
include "koneksi.php";

$id           = $_POST['id'];
$nama_produk   = $_POST['nama_produk'];
$harga_awal    = $_POST['harga_awal'];
$harga_proomo       = $_POST['harga_promo'];
$gambar_lama  = $_POST['gambar_lama'];

$gambar_baru  = $_FILES['gambar']['name'];
$tmp          = $_FILES['gambar']['tmp_name'];

if (!empty($gambar_baru)) {

    $ekstensi  = pathinfo($gambar_baru, PATHINFO_EXTENSION);
    $namaFile  = time() . "_" . rand(1000,9999) . "." . $ekstensi;

    move_uploaded_file($tmp, "asset/" . $namaFile);

    // Hapus gambar lama jika bukan default
    if (!empty($gambar_lama) && $gambar_lama !== "default.png") {
        if (file_exists("asset/" . $gambar_lama)) {
            unlink("asset/" . $gambar_lama);
        }
    }

    $query = "UPDATE promo SET
              nama_produk='$nama_produk',
              harga_awal='$harga_promo',
              harga_promo='$harga_promo',
              gambar='$namaFile'
              WHERE id='$id'";

} else {

    $query = "UPDATE promo SET
              nama_produk='$nama_produk',
              harga_awal='$harga_promo',
              harga_promo='$harga_promo',
              WHERE id='$id'";
}

mysqli_query($koneksi, $query);

header("Location: tampilData.php");
