<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_nilai=$id"));
?>
<h2>Edit Nilai</h2>
<form method="POST" action="proses_edit.php">
<input type="hidden" name="id" value="<?php echo $data['id_nilai']; ?>">
Nilai: <input type="text" name="nilai" value="<?php echo $data['nilai']; ?>"><br>
<input type="submit" value="Update">
</form>