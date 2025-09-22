<?php
include '../koneksi.php';
$nip = $_POST['nip'];
$nama = $_POST['nama'];
$mata_kuliah = $_POST['mata_kuliah'];
mysqli_query($koneksi, "INSERT INTO dosen(nip, nama, mata_kuliah) VALUES('$nip','$nama', '$mata_kuliah')");
header("Location: index.php");
?>