<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "petshop_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal");
}
?>
