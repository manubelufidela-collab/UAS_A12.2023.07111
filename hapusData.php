<?php
include "koneksi.php";

/* ===== hapusData ===== */
$id = $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "DELETE FROM promo WHERE id='$id'"
);

if (!$query) {
    die(mysqli_error($koneksi));
}

header("Location: tampilData.php");
?>
