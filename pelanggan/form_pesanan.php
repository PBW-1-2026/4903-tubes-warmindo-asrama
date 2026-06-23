<?php
session_start();
include "connection.php";

if (!isset($_SESSION['id_user'])) {
  header("location:login.php");
  exit();
}

$id_user = $_SESSION['id_user'];

// Pastikan keranjang tidak kosong sebelum lanjut isi form
$cek = mysqli_query($conn, "SELECT id_cart FROM cart WHERE id_user='" . (int)$id_user . "' LIMIT 1");

if (mysqli_num_rows($cek) == 0) {
  echo "<script>
    alert('Keranjang masih kosong!');
    window.location='cart.php';
    </script>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Data Pemesanan</title>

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
      border: 1px solid #FAC775;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #FAC775;
      border-radius: 10px;
      font-family: Poppins;
      font-size: 16px;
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
  </style>

</head>

<body>

  <nav>
    🧾 Data Pemesanan
  </nav>

  <div class="container">

    <div class="card">

      <form action="proses_checkout.php" method="POST">

        <label for="nama_pemesan">Nama Pemesan</label>
        <input type="text" id="nama_pemesan" name="nama_pemesan" required>

        <label for="nomor_meja">Nomor Meja</label>
        <input type="number" id="nomor_meja" name="nomor_meja" min="1" required>

        <label for="metode_pembayaran">Metode Pembayaran</label>
        <select id="metode_pembayaran" name="metode_pembayaran" required>
          <option value="Cash">Cash</option>
          <option value="Dana">Dana</option>
        </select>

        <label for="catatan">Catatan (opsional)</label>
        <textarea id="catatan" name="catatan" rows="3"></textarea>

        <button type="submit">Lanjut ke Pembayaran</button>

      </form>

    </div>

  </div>

</body>

</html>