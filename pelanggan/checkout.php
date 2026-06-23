<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "connection.php";

// cek login
if (!isset($_SESSION['id_user'])) {
  header("location:login.php");
  exit();
}

// cek id transaksi
if (empty($_GET['id'])) {
  echo "<script>
    alert('ID Transaksi tidak ditemukan!');
    window.location='menu.php';
  </script>";
  exit();
}

$id_user = $_SESSION['id_user'];
$id_transaksi = (int)$_GET['id'];

// ambil data transaksi
$stmt = mysqli_prepare($conn, "
  SELECT * FROM transaksi 
  WHERE id_transaksi = ? AND id_user = ? 
  LIMIT 1
");

mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($query) < 1) {
  echo "<script>
    alert('Data transaksi tidak ditemukan!');
    window.location='menu.php';
  </script>";
  exit();
}

$data = mysqli_fetch_assoc($query);

/* =========================
   PROSES PEMBAYARAN
========================= */
if (isset($_POST['bayar'])) {

  // kalau sudah selesai, jangan proses lagi
  if ($data['status'] == "Selesai") {
    echo "<script>
      alert('Transaksi sudah dibayar!');
      window.location='ulasan_tempat.php';
    </script>";
    exit();
  }

  // ambil detail transaksi
  $detail = mysqli_query($conn, "
    SELECT id_menu, qty 
    FROM detail_transaksi 
    WHERE id_transaksi = $id_transaksi
  ");

  // kurangi stok
  while ($row = mysqli_fetch_assoc($detail)) {
    $id_menu = (int)$row['id_menu'];
    $qty = (int)$row['qty'];

mysqli_begin_transaction($conn);

try {

  $detail = mysqli_query($conn, "
    SELECT id_menu, qty 
    FROM detail_transaksi 
    WHERE id_transaksi = $id_transaksi
  ");

  while ($row = mysqli_fetch_assoc($detail)) {
    $id_menu = (int)$row['id_menu'];
    $qty = (int)$row['qty'];

    mysqli_query($conn, "
      UPDATE menu 
      SET stok = stok - $qty 
      WHERE id_menu = $id_menu AND stok >= $qty
    ");
  }

  mysqli_query($conn, "
    UPDATE transaksi 
    SET status = 'Selesai' 
    WHERE id_transaksi = $id_transaksi
  ");

  mysqli_commit($conn);

  echo "<script>
    alert('Pembayaran Berhasil!');
    window.location='ulasan_tempat.php';
  </script>";

} catch (Exception $e) {
  mysqli_rollback($conn);
  echo "Gagal checkout: " . $e->getMessage();
}
  }

  // update status transaksi
  $stmt = mysqli_prepare($conn, "
    UPDATE transaksi 
    SET status = 'Selesai' 
    WHERE id_transaksi = ? AND id_user = ?
  ");

  mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);

  if (mysqli_stmt_execute($stmt)) {
    echo "<script>
      alert('Pembayaran Berhasil!');
      window.location='ulasan_tempat.php';
    </script>";
    exit();
  } else {
    echo mysqli_error($conn);
  }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Poppins;
}

body {
  background: #FAEEDA;
  color: #412402;
}

nav {
  background: #EF9F27;
  padding: 20px;
  text-align: center;
  font-size: 28px;
  font-weight: bold;
}

.container {
  width: 90%;
  max-width: 600px;
  margin: 30px auto;
}

.card {
  background: white;
  padding: 25px;
  border-radius: 20px;
  margin-bottom: 20px;
  border: 1px solid #FAC775;
}

.info {
  line-height: 35px;
  font-size: 18px;
}

.total {
  font-size: 35px;
  font-weight: bold;
  color: #EF9F27;
  text-align: right;
}

.qr {
  width: 220px;
  height: 220px;
  margin: 20px auto;
  border: 2px dashed #EF9F27;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 15px;
  overflow: hidden;
}

.qr img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.timer {
  font-size: 30px;
  text-align: center;
  color: #BA7517;
  font-weight: bold;
  margin: 20px;
}

button {
  width: 100%;
  padding: 15px;
  border: none;
  background: #EF9F27;
  font-size: 18px;
  font-weight: bold;
  border-radius: 15px;
  cursor: pointer;
}

button:hover {
  background: #BA7517;
  color: white;
}

.status {
  text-align: center;
  font-size: 22px;
  margin-top: 20px;
  font-weight: bold;
}
</style>
</head>

<body>

<nav>💳 Pembayaran</nav>

<div class="container">

  <div class="card">
    <h2>Informasi Pemesan</h2>
    <div class="info">
      Nama: <b><?= htmlspecialchars($data['nama_pemesan']) ?></b><br>
      Meja: <b><?= htmlspecialchars($data['nomor_meja']) ?></b><br>
      Metode: <b><?= htmlspecialchars($data['metode_pembayaran']) ?></b><br>
      Status: <b><?= htmlspecialchars($data['status']) ?></b>
    </div>
  </div>

  <?php if ($data['metode_pembayaran'] != "Cash") { ?>
    <div class="card">
      <h2>QR Pembayaran</h2>
      <div class="qr">
        <img src="../gambar/qris.jpeg" alt="QRIS">
      </div>
      <center>Silakan scan QRIS untuk pembayaran</center>
    </div>
  <?php } else { ?>
    <div class="card">
      <h2>Pembayaran Tunai</h2>
      <center>Silakan bayar langsung ke kasir</center>
    </div>
  <?php } ?>

  <div class="card">
    <h3>Total Pembayaran</h3>
    <div class="total">
      Rp<?= number_format($data['total_harga'], 0, ",", ".") ?>
    </div>
  </div>

  <div class="timer">15:00</div>

  <?php if ($data['status'] == "Pending") { ?>
    <form method="POST">
      <button name="bayar">Saya Sudah Bayar</button>
    </form>
  <?php } ?>

  <div class="status">
    <?= $data['status'] == "Pending"
        ? "⏳ Menunggu Pembayaran"
        : "✅ Pembayaran Berhasil"; ?>
  </div>

</div>

<script>
let waktu = 900;

setInterval(() => {
  let menit = Math.floor(waktu / 60);
  let detik = waktu % 60;

  document.querySelector(".timer").innerHTML =
    String(menit).padStart(2, '0') + ":" + String(detik).padStart(2, '0');

  if (waktu > 0) waktu--;
}, 1000);
</script>

</body>
</html>