<?php
include 'cek_admin.php';
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selesaikan'])) {

  $id_transaksi = (int)$_POST['id_transaksi'];

  $stmt = mysqli_prepare($conn, "UPDATE transaksi SET status='Selesai' WHERE id_transaksi=?");
  mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
  mysqli_stmt_execute($stmt);
}

header("location:kelola_pesanan.php");
exit();
