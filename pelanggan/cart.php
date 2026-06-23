<?php
session_start();
include "connection.php";

if (!isset($_SESSION['id_user'])) {
  header("location:login.php");
  exit();
}

$id_user = $_SESSION['id_user'];

// Tambah qty
if (isset($_GET['tambah'])) {

  $id_cart = (int)$_GET['tambah'];

  $stmt = mysqli_prepare($conn, "
    SELECT cart.qty, menu.stok
    FROM cart
    JOIN menu ON cart.id_menu = menu.id_menu
    WHERE cart.id_cart=? AND cart.id_user=?
  ");

  mysqli_stmt_bind_param($stmt, "ii", $id_cart, $id_user);
  mysqli_stmt_execute($stmt);

  $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

  if ($data && $data['qty'] < $data['stok']) {

    $stmt = mysqli_prepare(
      $conn,
      "UPDATE cart SET qty=qty+1 WHERE id_cart=? AND id_user=?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $id_cart, $id_user);
    mysqli_stmt_execute($stmt);

  } else {

    echo "<script>
      alert('Jumlah pesanan sudah mencapai stok yang tersedia!');
      window.location='cart.php';
    </script>";
    exit();
  }

  header("location:cart.php");
  exit();
}

// Kurang qty
if (isset($_GET['kurang'])) {

  $id_cart = (int)$_GET['kurang'];

  $stmt = mysqli_prepare($conn, "SELECT qty FROM cart WHERE id_cart=? AND id_user=?");
  mysqli_stmt_bind_param($stmt, "ii", $id_cart, $id_user);
  mysqli_stmt_execute($stmt);
  $cek = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

  if ($cek && $cek['qty'] > 1) {

    $stmt = mysqli_prepare($conn, "UPDATE cart SET qty=qty-1 WHERE id_cart=? AND id_user=?");
    mysqli_stmt_bind_param($stmt, "ii", $id_cart, $id_user);
    mysqli_stmt_execute($stmt);
  } else {

    $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id_cart=? AND id_user=?");
    mysqli_stmt_bind_param($stmt, "ii", $id_cart, $id_user);
    mysqli_stmt_execute($stmt);
  }

  header("location:cart.php");
  exit();
}

// Hapus item
if (isset($_GET['hapus'])) {

  $id_cart = (int)$_GET['hapus'];

  $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id_cart=? AND id_user=?");
  mysqli_stmt_bind_param($stmt, "ii", $id_cart, $id_user);
  mysqli_stmt_execute($stmt);

  header("location:cart.php");
  exit();
}

$stmt = mysqli_prepare($conn, "
SELECT
cart.*,
menu.nama_menu,
menu.harga,
menu.gambar,
menu.stok
FROM cart
JOIN menu
ON cart.id_menu=menu.id_menu
WHERE cart.id_user=?
");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Keranjang Warmindo</title>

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
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 25px;
      font-weight: bold;
    }

    .back {
      text-decoration: none;
      background: #633806;
      padding: 10px 20px;
      color: white;
      border-radius: 20px;
    }

    .container {
      width: 90%;
      max-width: 900px;
      margin: 30px auto;
    }

    h1 {
      margin-bottom: 20px;
    }

    .item {
      background: white;
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border: 1px solid #FAC775;
    }

    .left {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .left img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
    }

    .nama {
      font-size: 20px;
      font-weight: bold;
    }

    .harga {
      color: #EF9F27;
      font-weight: bold;
      margin-top: 5px;
    }

    .qty {
      margin-top: 5px;
    }

    .sub {
      margin-top: 5px;
      font-weight: bold;
    }

    .aksi {
      margin-top: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .plus,
    .minus,
    .delete {
      width: 35px;
      height: 35px;
      display: flex;
      justify-content: center;
      align-items: center;
      text-decoration: none;
      color: white;
      border-radius: 50%;
      font-weight: bold;
    }

    .plus {
      background: #EF9F27;
    }

    .minus {
      background: #633806;
    }

    .delete {
      background: red;
    }

    .aksi span {
      width: 30px;
      text-align: center;
      font-size: 18px;
      font-weight: bold;
    }

    .totalBox {
      background: white;
      padding: 20px;
      border-radius: 15px;
      border: 1px solid #FAC775;
      margin-top: 20px;
    }

    .total {
      font-size: 30px;
      font-weight: bold;
      color: #EF9F27;
      margin: 15px 0;
    }

    .checkout {
      display: block;
      width: 100%;
      padding: 15px;
      border: none;
      background: #EF9F27;
      color: #412402;
      font-size: 18px;
      font-weight: bold;
      border-radius: 15px;
      cursor: pointer;
      text-align: center;
      text-decoration: none;
    }

    .checkout:hover {
      background: #BA7517;
      color: white;
    }

    .kosong {
      text-align: center;
      padding: 50px;
      font-size: 22px;
      color: #854F0B;
    }
  </style>

</head>

<body>

  <nav>

    <div class="logo">
      🛒 Keranjang Warmindo
    </div>

    <a href="menu.php" class="back">
      ← Menu
    </a>

  </nav>

  <div class="container">

    <h1>Pesanan Anda</h1>

    <?php

    if (mysqli_num_rows($query) == 0) {

      echo "<div class='kosong'>Keranjang Masih Kosong</div>";
    } else {

      $total = 0;

      while ($data = mysqli_fetch_assoc($query)) {

        $subtotal = $data['harga'] * $data['qty'];

        $total += $subtotal;

    ?>

        <div class="item">

          <div class="left">

            <img src="../gambar/<?php echo htmlspecialchars($data['gambar']); ?>"
              alt="<?php echo htmlspecialchars($data['nama_menu']); ?>">

            <div>

              <div class="nama">
                <?php echo htmlspecialchars($data['nama_menu']); ?>
              </div>

              <div class="harga">
                Rp<?php echo number_format($data['harga'], 0, ",", "."); ?>
              </div>

              <div class="qty">
                Jumlah : <?php echo (int)$data['qty']; ?>
              </div>

              <div class="sub">
                Subtotal :
                Rp<?php echo number_format($subtotal, 0, ",", "."); ?>
              </div>

              <div class="aksi">

                <a class="minus" href="cart.php?kurang=<?php echo (int)$data['id_cart']; ?>">
                  -
                </a>

                <span>
                  <?php echo (int)$data['qty']; ?>
                </span>

                <?php if ($data['qty'] < $data['stok']) { ?>

                <a class="plus"
                  href="cart.php?tambah=<?php echo (int)$data['id_cart']; ?>">
                  +
                </a>

              <?php } else { ?>

                <span style="
                  width:35px;
                  height:35px;
                  display:flex;
                  justify-content:center;
                  align-items:center;
                  background:#ccc;
                  color:white;
                  border-radius:50%;">
                  +
                </span>

              <?php } ?>

                <a class="delete" href="cart.php?hapus=<?php echo (int)$data['id_cart']; ?>"
                  onclick="return confirm('Hapus menu ini?')">
                  x
                </a>

              </div>

            </div>

          </div>

        </div>

      <?php

      }

      ?>

      <div class="totalBox">

        <h2>Total Pembayaran</h2>

        <div class="total">
          Rp<?php echo number_format($total, 0, ",", "."); ?>
        </div>

        <a href="form_pesanan.php" class="checkout">
          Checkout
        </a>

      </div>

    <?php

    }

    ?>

  </div>

</body>

</html>