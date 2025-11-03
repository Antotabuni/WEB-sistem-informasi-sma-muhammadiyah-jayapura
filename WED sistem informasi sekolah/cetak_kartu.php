<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM peminjaman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Kartu Peminjaman</title>
<style>
body { font-family: Arial; }
table { border-collapse: collapse; width: 100%; margin-top: 20px; }
th, td { border: 1px solid #333; padding: 8px; text-align: left; }
th { background: #ddd; }
h2 { text-align: center; }
</style>
</head>
<body>
<h2>Kartu Peminjaman Buku</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Denda</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($data)): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['judul_buku'] ?></td>
    <td><?= $row['tgl_pinjam'] ?></td>
    <td><?= $row['tgl_kembali'] ?></td>
    <td>Rp<?= $row['denda'] ?></td>
  </tr>
  <?php endwhile; ?>
</table>

<script>
window.print();
</script>
</body>
</html>
