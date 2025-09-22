<?php
include '../koneksi.php';
$id_mhs = $_POST['id_mahasiswa'];
$id_mk = $_POST['id_matkul'];
$nilai = $_POST['nilai'];
mysqli_query($koneksi, "INSERT INTO nilai(id_mahasiswa, id_matkul, nilai) VALUES('$id_mhs','$id_mk','$nilai')");
header("Location: index.php");
?>