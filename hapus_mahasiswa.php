<?php
include 'koneksi.php';
$id = $_GET['id'];

$query = "DELETE FROM mahasiswa WHERE id_mahasiswa=$id";
if (mysqli_query($koneksi, $query)) {
    header("Location: index.php");
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>