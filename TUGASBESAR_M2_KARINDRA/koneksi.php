<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "modul_data_pelanggan";
$port = 3306;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>