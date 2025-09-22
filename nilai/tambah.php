<?php
include '../koneksi.php';
$mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
$matkul = mysqli_query($koneksi, "SELECT * FROM matakuliah");
?>
<h2>Tambah Nilai</h2>
<form method="POST" action="proses_tambah.php">
Mahasiswa: <select name="id_mahasiswa">
<?php while ($m = mysqli_fetch_assoc($mahasiswa)) {
  echo "<option value='{$m['id_mahasiswa']}'>{$m['nama']}</option>";
} ?>
</select><br>
Mata Kuliah: <select name="id_matkul">
<?php while ($mk = mysqli_fetch_assoc($matkul)) {
  echo "<option value='{$mk['id_matkul']}'>{$mk['nama_matkul']}</option>";
} ?>
</select><br>
Nilai: <input type="text" name="nilai"><br>
<input type="submit" value="Simpan">
</form>