<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan_id = $_POST['jurusan_id'];
$alamat = $_POST['alamat'];

$query = "INSERT INTO mahasiswa (nim, nama, jurusan_id, alamat)
          VALUES ('$nim', '$nama', '$jurusan_id', '$alamat')";

if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil disimpan. <a href='index.php'>Lihat Data</a>";
} else {
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>