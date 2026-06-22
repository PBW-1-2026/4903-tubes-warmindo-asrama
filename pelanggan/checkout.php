<?php
session_start();
include "connection.php";

if (!isset($_SESSION['id_user'])) {
  header("location:login.php");
  exit();
}

if (empty($_GET['id'])) {
  echo "<script>
    alert('ID Transaksi tidak ditemukan!');
    window.location='menu.php';
    </script>";
  exit();
}

$id_user       = $_SESSION['id_user'];
$id_transaksi  = (int)$_GET['id'];

// Pastikan transaksi ini milik user yang sedang login
$stmt = mysqli_prepare($conn, "
  SELECT *
  FROM transaksi
  WHERE id_transaksi = ? AND id_user = ?
  LIMIT 1
");
mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($query) < 1) {
  echo "<script>
    alert('Data transaksi tidak ada!');
    window.location='menu.php';
    </script>";
  exit();
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['bayar'])) {

  $stmt = mysqli_prepare($conn, "
    UPDATE transaksi
    SET status='Selesai'
    WHERE id_transaksi = ? AND id_user = ?
  ");
  mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);

  if (mysqli_stmt_execute($stmt)) {

    echo "<script>
        alert('Pembayaran Berhasil!');
        location='history.php';
        </script>";

    exit();
  } else {

    echo htmlspecialchars(mysqli_error($conn));
  }

  // Perbarui data status untuk ditampilkan di halaman ini
  $data['status'] = 'Selesai';
};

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

    .card h2 {
        margin-bottom: 15px;
    }

    .card h3 {
        margin-bottom: 15px;
        text-align: right;
    }

    .info {
        line-height: 35px;
        font-size: 18px;
    }

    .total {
        font-size: 35px;
        font-weight: bold;
        color: #EF9F27;
        margin-top: 15px;
        text-align: right;
    }

    .qr {
        width: 220px;
        height: 220px;
        background: white;
        border: 2px dashed #EF9F27;
        margin: 20px auto;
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
                <b>
                    <?php echo htmlspecialchars($data['nama_pemesan']); ?>
                </b>

                <br>

                Nomor Meja :
                <b>
                    <?php echo htmlspecialchars($data['nomor_meja']); ?>
                </b>

                <br>

                Metode Pembayaran :
                <b>
                    <?php echo htmlspecialchars($data['metode_pembayaran']); ?>
                </b>

                <br>

                Status :
                <b>
                    <?php echo htmlspecialchars($data['status']); ?>
                </b>

            </div>

        </div>

        <?php if ($data['metode_pembayaran'] != "Cash") { ?>

        <div class="card">

            <h2>QR Pembayaran</h2>

            <div class="qr">
                <img src="../gambar/qris.jpeg" alt="QRIS">
            </div>

            <center>
                Silakan lakukan pembayaran melalui QRIS
            </center>

        </div>

        <?php } else { ?>

        <div class="card">

            <h2>Pembayaran Tunai</h2>

            <center>
                Silakan lakukan pembayaran langsung ke kasir.
            </center>

        </div>

        <?php } ?>

            <center>

                Silakan lakukan pembayaran

            </center>

        </div>

        <div class="card">

            <h3>Total Pembayaran</h3>

            <div class="total">

                Rp<?php echo number_format(
            $data['total_harga'],
            0,
            ",",
            "."
          ); ?>

            </div>

        </div>

        <div class="timer">

            15:00

        </div>

        <?php if ($data['status'] == "Pending") { ?>

        <form method="POST">

            <button name="bayar">

                Saya Sudah Bayar

            </button>

        </form>

        <?php } ?>

        <div class="status">

            <?php

      if ($data['status'] == "Pending") {

        echo "⏳ Menunggu Pembayaran";
      } else {

        echo "✅ Pembayaran Berhasil";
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