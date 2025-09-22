<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_pelanggan='$user_id' ORDER BY id_transaksi DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Transaksi</title>
</head>
<body>
  <h2>Riwayat Transaksi</h2>
  <table border="1" cellpadding="8">
    <tr>
      <th>ID Transaksi</th>
      <th>Tanggal</th>
      <th>Total</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $row['id_transaksi'] ?></td>
      <td><?= $row['tanggal'] ?></td>
      <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
