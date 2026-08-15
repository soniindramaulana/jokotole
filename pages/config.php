<?php
// Ambil URL database JawsDB jika ada di server Heroku
$jawsdb_url = getenv('JAWSDB_MARIA_URL') ?: getenv('JAWSDB_URL');

if ($jawsdb_url) {
    $dbparts = parse_url($jawsdb_url);
    $hostname = $dbparts['qz8si2yulh3i7gl3.cbetxkdyhwsb.us-east-1.rds.amazonaws.com'];
    $username = $dbparts['scc73ahhz6udeiqg'];
    $password = $dbparts['ioachfswug3ff3ea'];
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