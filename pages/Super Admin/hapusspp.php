<?php
include_once '../Koneksi.php';
$id = $_GET['id'];
$sql = "DELETE FROM pembayaran_spp WHERE id_pembayaran=$id";
$hasil = mysqli_query($conn,$sql);

if ($hasil){
   header("location:spp.php");
}
?>