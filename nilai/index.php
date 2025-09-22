<?php
include '../koneksi.php';
$query = "SELECT n.id_nilai, m.nama, mk.nama_matkul, n.nilai FROM nilai n
          JOIN mahasiswa m ON n.id_mahasiswa = m.id_mahasiswa
          JOIN matakuliah mk ON n.id_matkul = mk.id_matkul";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Nilai</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; margin: 0; padding: 0; }
    header { background: #004d99; padding: 20px; color: white; text-align: center; }
    nav a {
      background: #007bff; color: white; padding: 10px 15px;
      text-decoration: none; margin: 5px; display: inline-block; border-radius: 5px;
    }
    nav a:hover { background: #0056b3; }
    main { padding: 20px; }
    table { width: 100%; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background: #007bff; color: white; }
  </style>
</head>
<body>

<header>
  <h2>Data Nilai Mahasiswa</h2>
</header>

<nav>
  <a href="../index.php">Mahasiswa</a>
  <a href="../dosen/index.php">Dosen</a>
  <a href="../matakuliah/index.php">Mata Kuliah</a>
  <a href="index.php">Nilai</a>
</nav>

<main>
  <a href="tambah.php" style="background: green; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px;">+ Tambah Nilai</a>
  <table>
    <tr>
      <th>No</th><th>Nama</th>
      <th>Mata Kuliah</th>
      <th>Nilai</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($n = mysqli_fetch_assoc($result)) : ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $n['nama'] ?></td>
      <td><?= $n['nama_matkul'] ?></td>
      <td><?= $n['nilai'] ?></td>
     <td>
  <a href="edit.php?id=<?= $n['id_nilai'] ?>" style="background: orange; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; margin-right: 30px;">Edit</a>
  <a href="hapus.php?id=<?= $n['id_nilai'] ?>" onclick="return confirm('Yakin hapus?')" style="background: red; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">Hapus</a>
</td>
    </tr>
    <?php endwhile; ?>
  </table>
</main>

</body>
</html>