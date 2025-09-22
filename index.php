<?php
include 'koneksi.php';

$query = "SELECT m.id_mahasiswa, m.nim, m.nama, j.nama_jurusan, m.alamat 
          FROM mahasiswa m 
          JOIN jurusan j ON m.jurusan_id = j.id_jurusan";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Mahasiswa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    h2 {
      color: #333;
      text-align: center;
    }

    .menu {
      margin-bottom: 20px;
      text-align: center;
    }

    .menu a {
      display: inline-block;
      padding: 10px 15px;
      margin: 5px;
      background: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }

    .menu a:hover {
      background: #0056b3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #f2f2f2;
    }

    .tambah {
      display: inline-block;
      margin-bottom: 10px;
      padding: 8px 12px;
      background: green;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }

    .tambah:hover {
      background: darkgreen;
    }

    .btn {
      padding: 5px 10px;
      border-radius: 4px;
      color: white;
      text-decoration: none;
      margin-right: 5px;
    }

    .btn-edit {
      background-color: orange;
    }

    .btn-hapus {
      background-color: red;
    }

    .btn-edit:hover {
      background-color: darkorange;
    }

    .btn-hapus:hover {
      background-color: darkred;
    }
  </style>
</head>
<body>

<h2>Daftar Mahasiswa</h2>

<div class="menu">
  <a href="index.php">Mahasiswa</a>
  <a href="dosen/index.php">Dosen</a>
  <a href="matakuliah/index.php">Mata Kuliah</a>
  <a href="nilai/index.php">Nilai</a>
</div>

<a href="tambah_mahasiswa.php" class="tambah">+ Tambah Mahasiswa</a>

<table>
  <tr>
    <th>No</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Alamat</th>
    <th>Aksi</th>
  </tr>
  <?php
  $no = 1;
  while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>$no</td>
              <td>{$row['nim']}</td>
              <td>{$row['nama']}</td>
              <td>{$row['nama_jurusan']}</td>
              <td>{$row['alamat']}</td>
              <td>
                <a href='edit_mahasiswa.php?id={$row['id_mahasiswa']}' class='btn btn-edit'>Edit</a>
                <a href='hapus_mahasiswa.php?id={$row['id_mahasiswa']}' class='btn btn-hapus' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
              </td>
            </tr>";
      $no++;
  }
  ?>
</table>

</body>
</html>