<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id_mahasiswa=$id"));
$jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan");
?>

<h2>Edit Mahasiswa</h2>
<form method="POST" action="proses_edit.php">
  <input type="hidden" name="id" value="<?php echo $data['id_mahasiswa']; ?>">
  NIM: <input type="text" name="nim" value="<?php echo $data['nim']; ?>"><br>
  Nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>"><br>
  Jurusan:
  <select name="jurusan_id">
    <?php while ($j = mysqli_fetch_assoc($jurusan)) {
      $selected = ($j['id_jurusan'] == $data['jurusan_id']) ? "selected" : "";
      echo "<option value='{$j['id_jurusan']}' $selected>{$j['nama_jurusan']}</option>";
    } ?>
  </select><br>
  Alamat: <textarea name="alamat"><?php echo $data['alamat']; ?></textarea><br>
  <input type="submit" value="Update">
</form>