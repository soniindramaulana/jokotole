<?php
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "jokotole";

$koneksi = mysqli_connect($server, $user, $password, $nama_database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
