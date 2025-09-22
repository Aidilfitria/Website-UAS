<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM dosen WHERE id_dosen=$id"));
?>
<h2>Edit Dosen</h2>
<form method="POST" action="proses_edit.php">
<input type="hidden" name="id" value="<?php echo $data['id_dosen']; ?>">
NIP: <input type="text" name="nip" value="<?php echo $data['nip']; ?>"><br>
Nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>"><br>
Mata Kuliah: <input type="text" name="mata_kuliah" value="<?php echo $data['mata_kuliah']; ?>"><br>
<input type="submit" value="Update">
</form>