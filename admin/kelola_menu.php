<?php
include 'cek_admin.php';
include '../connection.php';

$query = mysqli_query($conn, "SELECT * FROM menu ORDER BY id_menu DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Kelola Menu</title>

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
      padding: 15px 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
    }

    nav .menu {
      display: flex;
      gap: 20px;
    }

    nav .menu a {
      text-decoration: none;
      color: #412402;
      font-weight: 600;
    }

    nav .menu a.active {
      border-bottom: 2px solid #412402;
    }

    .logout {
      background: #633806;
      padding: 8px 18px;
      color: white;
      text-decoration: none;
      border-radius: 20px;
      font-size: 14px;
    }

    .container {
      padding: 30px 8% 40px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .top-bar h1 {
      color: #412402;
    }

    .btn-add {
      background: #EF9F27;
      color: #412402;
      text-decoration: none;
      padding: 12px 22px;
      border-radius: 10px;
      font-weight: bold;
    }

    .btn-add:hover {
      background: #BA7517;
      color: white;
    }

    .table-card {
      background: white;
      border-radius: 15px;
      border: 1px solid #FAC775;
      padding: 20px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 700px;
    }

    th,
    td {
      text-align: left;
      padding: 12px;
      border-bottom: 1px solid #FAC775;
      font-size: 14px;
      vertical-align: middle;
    }

    th {
      color: #854F0B;
    }

    .thumb {
      width: 55px;
      height: 55px;
      object-fit: cover;
      border-radius: 8px;
    }

    .badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      color: white;
      background: #EF9F27;
    }

    .stok-low {
      color: red;
      font-weight: bold;
    }

    .aksi a {
      text-decoration: none;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: bold;
      margin-right: 5px;
      display: inline-block;
    }

    .edit {
      background: #EF9F27;
      color: #412402;
    }

    .edit:hover {
      background: #BA7517;
      color: white;
    }

    .hapus {
      background: red;
      color: white;
    }

    .hapus:hover {
      background: #b30000;
    }

    .empty {
      text-align: center;
      padding: 30px;
      color: #854F0B;
    }
  </style>

</head>

<body>

  <nav>

    <div class="logo">
      🍜 Warmindo Admin
    </div>

    <div class="menu">
      <a href="index.php">Dashboard</a>
      <a href="kelola_menu.php" class="active">Kelola Menu</a>
      <a href="kelola_pesanan.php">Kelola Pesanan</a>
    </div>

    <a href="../logout.php" class="logout">
      Logout
    </a>

  </nav>

  <div class="container">

    <div class="top-bar">
      <h1>Kelola Menu</h1>
      <a href="form_menu.php" class="btn-add">+ Tambah Menu</a>
    </div>

    <div class="table-card">

      <?php if (mysqli_num_rows($query) == 0) { ?>

        <div class="empty">Belum ada data menu</div>

      <?php } else { ?>

        <table>
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Nama Menu</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
              <tr>
                <td>
                  <?php
                    $img = !empty($row['gambar']) ? "../gambar/" . $row['gambar'] : "../gambar/default.png";
                    ?>
                    <img class="thumb" src="<?php echo $img; ?>"
                   alt="">
                </td>
                <td><?php echo htmlspecialchars($row['nama_menu']); ?></td>
                <td><span class="badge"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                <td>Rp<?php echo number_format($row['harga'], 0, ",", "."); ?></td>
                <td class="<?php echo $row['stok'] <= 5 ? 'stok-low' : ''; ?>">
                  <?php echo $row['stok']; ?>
                </td>
                <td class="aksi">
                  <a class="edit" href="form_menu.php?id=<?php echo $row['id_menu']; ?>">Edit</a>
                  <a class="hapus" href="proses_hapus_menu.php?id=<?php echo $row['id_menu']; ?>"
                    onclick="return confirm('Hapus menu ini?')">Hapus</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>

      <?php } ?>

    </div>

  </div>

</body>

</html>