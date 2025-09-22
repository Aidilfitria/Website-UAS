<?php
include '../koneksi.php';
$id = $_POST['id'];
$nilai = $_POST['nilai'];
mysqli_query($koneksi, "UPDATE nilai SET nilai='$nilai' WHERE id_nilai=$id");
header("Location: index.php");
?>