<?php
include 'koneksi.php';
$jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan");
?>

<h2>Form Tambah Mahasiswa</h2>
<form method="POST" action="proses_tambah.php">
  NIM: <input type="text" name="nim"><br>
  Nama: <input type="text" name="nama"><br>
  Jurusan:
  <select name="jurusan_id">
    <?php while ($j = mysqli_fetch_assoc($jurusan)) {
      echo "<option value='{$j['id_jurusan']}'>{$j['nama_jurusan']}</option>";
    } ?>
  </select><br>
  Alamat: <textarea name="alamat"></textarea><br>
  <input type="submit" value="Simpan">
</form>