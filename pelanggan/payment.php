<?php
session_start();
include "connection.php";

if (!isset($_GET['id'])) {
  header("Location: checkout.php");
  exit();
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn, "
SELECT * FROM transaksi
WHERE id_transaksi='$id'
");

if (mysqli_num_rows($query) == 0) {
  echo "Data transaksi tidak ditemukan!";
  exit();
}

$data = mysqli_fetch_assoc($query);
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
      max-width: 500px;
      margin: 30px auto;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 20px;
      margin-bottom: 20px;
      border: 1px solid #FAC775;
    }

    .card h2 {
      margin-bottom: 15px;
    }

    .info {
      line-height: 35px;
    }

    .total {
      font-size: 35px;
      color: #EF9F27;
      margin-top: 15px;
      font-weight: bold;
    }

    .qr {
      width: 220px;
      height: 220px;
      background: white;
      margin: 20px auto;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 100px;
      border: 2px solid #EF9F27;
      border-radius: 10px;
    }

    .timer {
      font-size: 28px;
      text-align: center;
      color: #BA7517;
      margin: 20px 0;
      font-weight: bold;
    }

    button {
      width: 100%;
      padding: 15px;
      border: none;
      background: #EF9F27;
      color: #412402;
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

  <nav>
    💳 Pembayaran
  </nav>

  <div class="container">

    <div class="card">

      <h2>Informasi Pemesan</h2>

      <div class="info">

        Nama :
        <b><?php echo $data['nama_pemesan']; ?></b>

        <br>

        Meja :
        <b><?php echo $data['nomor_meja']; ?></b>

        <br>

        Metode :
        <b><?php echo $data['metode_pembayaran']; ?></b>

      </div>

    </div>

    <div class="card">

      <h2>Scan QRIS</h2>

      <div class="qr">

        ▦

      </div>

      <center>
        Silakan lakukan pembayaran
      </center>

    </div>

    <div class="card">

      <h2>Total</h2>

      <div class="total">

        Rp<?php echo number_format($data['total_harga'], 0, ",", "."); ?>

      </div>

    </div>

    <div class="timer">

      15:00

    </div>

    <form method="POST">

      <button name="bayar">

        Saya Sudah Bayar

      </button>

    </form>

    <div class="status">

      if(isset($_POST['bayar'])){

      mysqli_query($conn,"
      UPDATE transaksi
      SET status_pembayaran='Lunas'
      WHERE id_transaksi='$id'
      ");

      echo "<script>
        alert('Pembayaran berhasil!');
        window.location = 'history.php';
      </script>";

      exit();

      }
      <?php

      if ($data['status'] == "Lunas") {
        echo "✅ Pembayaran Berhasil";
      } else {
        echo "Menunggu Pembayaran";
      }

      ?>

    </div>

  </div>

  <script>
    let waktu = 900;

    setInterval(function() {

      let menit = Math.floor(waktu / 60);

      let detik = waktu % 60;

      if (menit < 10) {
        menit = "0" + menit;
      }

      if (detik < 10) {
        detik = "0" + detik;
      }

      document.querySelector(".timer").innerHTML =
        menit + ":" + detik;

      if (waktu > 0) {
        waktu--;
      }

    }, 1000);
  </script>

</body>

</html>