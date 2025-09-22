<?php
include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan_id = $_POST['jurusan_id'];
$alamat = $_POST['alamat'];

$query = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan_id='$jurusan_id', alamat='$alamat' 
          WHERE id_mahasiswa=$id";

if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil diperbarui. <a href='index.php'>Lihat Data</a>";
} else {
    echo "Gagal memperbarui: " . mysqli_error($koneksi);
}
?>