<?php
include 'cek_admin.php';
include 'connection.php';

$filter = $_GET['status'] ?? 'semua';

if ($filter == 'Pending' || $filter == 'Selesai') {
  $stmt = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE status = ? ORDER BY tanggal DESC");
  mysqli_stmt_bind_param($stmt, "s", $filter);
  mysqli_stmt_execute($stmt);
  $query = mysqli_stmt_get_result($stmt);
} else {
  $query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Kelola Pesanan</title>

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
      flex-wrap: wrap;
      gap: 10px;
    }

    .top-bar h1 {
      color: #412402;
    }

    .filter {
      display: flex;
      gap: 10px;
    }

    .filter a {
      text-decoration: none;
      padding: 8px 18px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 600;
      color: #854F0B;
      border: 1px solid #FAC775;
    }

    .filter a.active {
      background: #EF9F27;
      color: #412402;
      border-color: #EF9F27;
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
      min-width: 750px;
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

    .aksi a,
    .aksi button {
      text-decoration: none;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: bold;
      margin-right: 5px;
      display: inline-block;
      border: none;
      cursor: pointer;
      font-family: Poppins, sans-serif;
    }

    .detail {
      background: #EF9F27;
      color: #412402;
    }

    .detail:hover {
      background: #BA7517;
      color: white;
    }

    .selesaikan {
      background: #4CAF50;
      color: white;
    }

    .selesaikan:hover {
      background: #3d8b40;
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
      <a href="kelola_menu.php">Kelola Menu</a>
      <a href="kelola_pesanan.php" class="active">Kelola Pesanan</a>
    </div>

    <a href="../logout.php" class="logout">
      Logout
    </a>

  </nav>

  <div class="container">

    <div class="top-bar">

      <h1>Kelola Pesanan</h1>

      <div class="filter">
        <a href="kelola_pesanan.php?status=semua"
          class="<?php echo $filter == 'semua' ? 'active' : ''; ?>">Semua</a>
        <a href="kelola_pesanan.php?status=Pending"
          class="<?php echo $filter == 'Pending' ? 'active' : ''; ?>">Pending</a>
        <a href="kelola_pesanan.php?status=Selesai"
          class="<?php echo $filter == 'Selesai' ? 'active' : ''; ?>">Selesai</a>
      </div>

    </div>

    <div class="table-card">

      <?php if (mysqli_num_rows($query) == 0) { ?>

        <div class="empty">Belum ada data pesanan</div>

      <?php } else { ?>

        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Pemesan</th>
              <th>No. Meja</th>
              <th>Metode</th>
              <th>Total</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($t = mysqli_fetch_assoc($query)) { ?>
              <tr>
                <td>#<?php echo $t['id_transaksi']; ?></td>
                <td><?php echo htmlspecialchars($t['nama_pemesan']); ?></td>
                <td><?php echo htmlspecialchars($t['nomor_meja']); ?></td>
                <td><?php echo htmlspecialchars($t['metode_pembayaran']); ?></td>
                <td>Rp<?php echo number_format($t['total_harga'], 0, ",", "."); ?></td>
                <td>
                  <?php if ($t['status'] == 'Pending') { ?>
                    <span class="badge pending">Pending</span>
                  <?php } else { ?>
                    <span class="badge selesai">Selesai</span>
                  <?php } ?>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                <td class="aksi">
                  <a class="detail" href="detail_pesanan.php?id=<?php echo $t['id_transaksi']; ?>">Detail</a>
                  <?php if ($t['status'] == 'Pending') { ?>
                    <form action="proses_pesanan.php" method="POST" style="display:inline;">
                      <input type="hidden" name="id_transaksi" value="<?php echo $t['id_transaksi']; ?>">
                      <button type="submit" name="selesaikan" class="selesaikan"
                        onclick="return confirm('Tandai pesanan ini selesai?')">Selesaikan</button>
                    </form>
                  <?php } ?>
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