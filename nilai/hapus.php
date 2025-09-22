<?php
include '../koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM nilai WHERE id_nilai=$id");
header("Location: index.php");
?>
