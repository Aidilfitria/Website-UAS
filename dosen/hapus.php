<?php
include '../koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM dosen WHERE id_dosen=$id");
header("Location: index.php");
?>