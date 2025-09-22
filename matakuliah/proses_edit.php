<?php
include '../koneksi.php';
$id = $_POST['id'];
$nama = $_POST['nama_matkul'];
$sks = $_POST['sks'];
mysqli_query($koneksi, "UPDATE matakuliah SET nama_matkul='$nama', sks='$sks' WHERE id_matkul=$id");
header("Location: index.php");
?>