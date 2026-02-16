<?php
$koneksi = mysqli_connect("localhost", "root", "", "pemweb");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi database berhasil!";
?>