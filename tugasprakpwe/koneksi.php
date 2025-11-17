<?php
$koneksi = mysqli_connect("localhost", "root", "", "bioskop");

if (!$koneksi) {
    die("Koneksi gagal : " . mysqli_connect_error());
}
?>