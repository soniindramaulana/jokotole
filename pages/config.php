<?php
// Ambil URL database JawsDB jika ada di server Heroku
$jawsdb_url = getenv('JAWSDB_MARIA_URL') ?: getenv('JAWSDB_URL');

if ($jawsdb_url) {
    $dbparts = parse_url($jawsdb_url);
    $hostname = $dbparts['host'];
    $username = $dbparts['user'];
    $password = $dbparts['pass'];
    $database = ltrim($dbparts['path'], '/');
} else {
    // Pengaturan lokal laptop
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "jokotole";
}

$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>