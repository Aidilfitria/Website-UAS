<?php
include '../koneksi.php';
$id = $_POST['id'];
$nip = $_POST['nip'];
$nama = $_POST['nama'];
$mata_kuliah = $_POST['mata_kuliah'];
mysqli_query($koneksi, "UPDATE dosen SET nip='$nip', nama='$nama', mata_kuliah='$mata_kuliah' WHERE id_dosen=$id");
header("Location: index.php");
?>