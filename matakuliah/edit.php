<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM matakuliah WHERE id_matkul=$id"));
?>
<h2>Edit Mata Kuliah</h2>
<form method="POST" action="proses_edit.php">
<input type="hidden" name="id" value="<?php echo $data['id_matkul']; ?>">
Nama: <input type="text" name="nama_matkul" value="<?php echo $data['nama_matkul']; ?>"><br>
SKS: <input type="number" name="sks" value="<?php echo $data['sks']; ?>"><br>
<input type="submit" value="Update">
</form>