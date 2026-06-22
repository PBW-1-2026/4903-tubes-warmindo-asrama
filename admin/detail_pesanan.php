<?php
include 'cek_admin.php';
include 'connection.php';

if (empty($_GET['id'])) {
  header("location:kelola_pesanan.php");
  exit();
}

$id_transaksi = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE id_transaksi = ?");
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
  echo "<script>alert('Transaksi tidak ditemukan!'); window.location='kelola_pesanan.php';</script>";
  exit();
}

$transaksi = mysqli_fetch_assoc($result);

$stmt = mysqli_prepare($conn, "
  SELECT detail_transaksi.*, menu.nama_menu, menu.gambar
  FROM detail_transaksi
  JOIN menu ON detail_transaksi.id_menu = menu.id_menu
  WHERE detail_transaksi.id_transaksi = ?
");
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Detail Pesanan #<?php echo $transaksi['id_transaksi']; ?></title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Poppins, sans-serif;
    }

    body {
      background: #FAEEDA;
      color: #412402;
    }

    nav {
      background: #EF9F27;
      padding: 20px;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
    }

    .container {
      width: 90%;
      max-width: 700px;
      margin: 30px auto;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 20px;
      border: 1px solid #FAC775;
      margin-bottom: 20px;
    }

    .card h2 {
      margin-bottom: 15px;
    }

    .info {
      line-height: 32px;
      font-size: 16px;
    }

    .badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      color: white;
    }

    .badge.pending {
      background: #BA7517;
    }

    .badge.selesai {
      background: #4CAF50;
    }

    .item {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 12px 0;
      border-bottom: 1px solid #FAC775;
    }

    .item:last-child {
      border-bottom: none;
    }

    .item img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 10px;
    }

    .item .nama {
      flex: 1;
      font-weight: bold;
    }

    .item .qty {
      color: #854F0B;
    }

    .item .sub {
      font-weight: bold;
      color: #EF9F27;
    }

    .total {
      font-size: 28px;
      font-weight: bold;
      color: #EF9F27;
      text-align: right;
      margin-top: 15px;
    }

    .back {
      display: block;
      text-align: center;
      padding: 14px;
      background: #633806;
      color: white;
      text-decoration: none;
      border-radius: 15px;
      font-weight: bold;
    }

    .back:hover {
      background: #412402;
    }
  </style>

</head>

<body>

  <nav>
    🧾 Detail Pesanan #<?php echo $transaksi['id_transaksi']; ?>
  </nav>

  <div class="container">

    <div class="card">

      <h2>Informasi Pemesan</h2>

      <div class="info">

        Nama : <b><?php echo htmlspecialchars($transaksi['nama_pemesan']); ?></b>
        <br>
        Nomor Meja : <b><?php echo htmlspecialchars($transaksi['nomor_meja']); ?></b>
        <br>
        Metode Pembayaran : <b><?php echo htmlspecialchars($transaksi['metode_pembayaran']); ?></b>
        <br>
        Catatan : <b><?php echo $transaksi['catatan'] ? htmlspecialchars($transaksi['catatan']) : '-'; ?></b>
        <br>
        Tanggal : <b><?php echo date('d/m/Y H:i', strtotime($transaksi['tanggal'])); ?></b>
        <br>
        Status :
        <?php if ($transaksi['status'] == 'Pending') { ?>
          <span class="badge pending">Pending</span>
        <?php } else { ?>
          <span class="badge selesai">Selesai</span>
        <?php } ?>

      </div>

    </div>

    <div class="card">

      <h2>Item Pesanan</h2>

      <?php while ($item = mysqli_fetch_assoc($items)) { ?>
        <div class="item">
          <img src="../gambar/<?php echo htmlspecialchars($item['gambar']); ?>" alt="">
          <div class="nama"><?php echo htmlspecialchars($item['nama_menu']); ?></div>
          <div class="qty">x<?php echo $item['qty']; ?></div>
          <div class="sub">Rp<?php echo number_format($item['subtotal'], 0, ",", "."); ?></div>
        </div>
      <?php } ?>

      <div class="total">
        Total: Rp<?php echo number_format($transaksi['total_harga'], 0, ",", "."); ?>
      </div>

    </div>

    <a href="kelola_pesanan.php" class="back">← Kembali ke Daftar Pesanan</a>

  </div>

</body>

</html>