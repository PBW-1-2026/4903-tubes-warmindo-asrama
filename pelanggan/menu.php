<?php
session_start();
include "cek_pelanggan.php";
include "connection.php";

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit();
}

$id_user = $_SESSION['id_user'];
$nama    = $_SESSION['nama'];

if (isset($_GET['id_menu'])) {

  $id_menu = (int)$_GET['id_menu'];

  // Cek apakah menu sudah ada di keranjang (prepared statement)
  $stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM cart WHERE id_user = ? AND id_menu = ?"
  );
  mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_menu);
  mysqli_stmt_execute($stmt);
  $cek = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($cek) > 0) {

    // Update qty jika sudah ada
    $stmt = mysqli_prepare(
      $conn,
      "UPDATE cart SET qty = qty + 1 WHERE id_user = ? AND id_menu = ?"
    );
    mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_menu);
    mysqli_stmt_execute($stmt);
  } else {

    // Insert baru jika belum ada
    $stmt = mysqli_prepare(
      $conn,
      "INSERT INTO cart (id_user, id_menu, qty) VALUES (?, ?, 1)"
    );
    mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_menu);
    mysqli_stmt_execute($stmt);
  }

  header("Location: menu.php");
  exit();
}

$query = mysqli_query($conn, "SELECT * FROM menu");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Menu Warmindo</title>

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
      padding-bottom: 90px;
    }

    nav {
      background: #EF9F27;
      padding: 15px 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 25px;
      font-weight: bold;
      color: #412402;
    }

    .user {
      font-weight: bold;
      color: #412402;
    }

    .logout {
      background: #633806;
      padding: 8px 15px;
      color: white;
      text-decoration: none;
      border-radius: 20px;
    }

    .hero {
      padding: 30px 8%;
    }

    .hero h1 {
      color: #412402;
    }

    .hero p {
      color: #854F0B;
    }

    .container {
      padding: 0 8% 30px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid #FAC775;
      transition: .3s;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .info {
      padding: 15px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .info h2 {
      color: #412402;
      margin-bottom: 5px;
    }

    .kategori {
      color: #854F0B;
      margin-bottom: 10px;
    }

    /* BARU: Pembungkus harga dan tombol didorong otomatis ke paling bawah card */
    .action-box {
      margin-top: auto; 
      display: flex;
      flex-direction: column;
    }
 
    .harga {
      font-size: 22px;
      font-weight: bold;
      color: #EF9F27;
      margin: 5px 0 10px 0;
    }

    .add {
      display: block;
      width: 100%;
      padding: 12px;
      border: none;
      text-align: center;
      text-decoration: none;
      background: #EF9F27;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      color: #412402;
    }

    .add:hover {
      background: #BA7517;
      color: white;
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      width: 100%;
      background: white;
      display: flex;
      justify-content: space-around;
      padding: 12px;
      border-top: 2px solid #FAC775;
    }

    .bottom-nav a {
      text-decoration: none;
      color: #854F0B;
      text-align: center;
    }

    .active {
      color: #EF9F27;
      font-weight: bold;
    }
  </style>

</head>

<body>

  <nav>
    <div class="logo">
      🍜 Warmindo Asrama
    </div>

    <div class="user">
      Halo, <?php echo htmlspecialchars($nama); ?>
    </div>

    <a href="logout.php" class="logout">
      Logout
    </a>
  </nav>

  <section class="hero">
    <h1>Menu</h1>
    <p>
      Pilih makanan dan minuman favoritmu.
    </p>
  </section>

  <div class="container">
    <?php
    while ($data = mysqli_fetch_array($query)) {
    ?>
      <div class="card">
        <img src="../gambar/<?php echo htmlspecialchars($data['gambar']); ?>"
          alt="<?php echo htmlspecialchars($data['nama_menu']); ?>">

        <div class="info">
          <h2>
            <?php echo htmlspecialchars($data['nama_menu']); ?>
          </h2>

          <div class="kategori">
            <?php echo htmlspecialchars($data['kategori']); ?>
          </div>

          <div class="action-box">
            <div class="harga">
              Rp<?php echo number_format($data['harga'], 0, ",", "."); ?>
            </div>

            <a href="menu.php?id_menu=<?php echo (int)$data['id_menu']; ?>" class="add">
              Tambah Keranjang
            </a>
          </div>
          
        </div>
      </div>
    <?php
    }
    ?>
  </div>

  <div class="bottom-nav">
    <a href="menu.php" class="active">
      🍜
      <br>
      Menu
    </a>

    <a href="cart.php">
      🛒
      <br>
      Cart
    </a>

    <a href="history.php">
     📋
     <br>
     History
    </a>

    <a href="ulasan_tempat.php">
      💬
      <br>
      Ulasan Tempat
    </a>
  </div>

</body>

</html>