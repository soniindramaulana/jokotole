<?php
session_start();
include_once '../Koneksi.php';
$id = $_GET['id'];
$sql = "DELETE FROM galeri_prestasi WHERE id_prestasi=$id";
$hasil = mysqli_query($conn,$sql);

if ($hasil){
   $_SESSION["sukses"] = 'Data Berhasil Dihapus';
   header("location:galeriprestasi.php");
}
?>