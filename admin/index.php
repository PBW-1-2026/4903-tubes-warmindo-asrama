<?php
include 'cek_admin.php';
include 'connection.php';

$nama = $_SESSION['nama'];

// Statistik ringkas
$totalMenu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu"))['total'];

$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='pelanggan'"))['total'];

$pesananPending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi WHERE status='Pending'"))['total'];

$pesananSelesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi WHERE status='Selesai'"))['total'];

$pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM transaksi WHERE status='Selesai'"))['total'];
$pendapatan = $pendapatan ?? 0;

// 5 transaksi terbaru
$transaksiTerbaru = mysqli_query($conn, "
  SELECT *
  FROM transaksi
  ORDER BY tanggal DESC
  LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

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
            color: #412402;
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

        .hero {
            padding: 30px 8% 10px;
        }

        .hero h1 {
            color: #412402;
        }

        .hero p {
            color: #854F0B;
            margin-top: 5px;
        }

        .container {
            padding: 20px 8% 40px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 15px;
            border: 1px solid #FAC775;
            padding: 20px;
        }

        .card .label {
            color: #854F0B;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .card .value {
            font-size: 28px;
            font-weight: bold;
            color: #EF9F27;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            border: 1px solid #FAC775;
            padding: 20px;
            overflow-x: auto;
        }

        .table-card h2 {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #FAC775;
            font-size: 14px;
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

        .empty {
            text-align: center;
            padding: 20px;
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
            <a href="index.php" class="active">Dashboard</a>
            <a href="kelola_menu.php">Kelola Menu</a>
            <a href="kelola_pesanan.php">Kelola Pesanan</a>
        </div>

        <a href="../logout.php" class="logout">
            Logout
        </a>

    </nav>

    <section class="hero">
        <h1>Halo, <?php echo htmlspecialchars($nama); ?> 👋</h1>
        <p>Berikut ringkasan aktivitas Warmindo hari ini.</p>
    </section>

    <div class="container">

        <div class="stats">

            <div class="card">
                <div class="label">Total Menu</div>
                <div class="value"><?php echo $totalMenu; ?></div>
            </div>

            <div class="card">
                <div class="label">Total Pelanggan</div>
                <div class="value"><?php echo $totalUser; ?></div>
            </div>

            <div class="card">
                <div class="label">Pesanan Pending</div>
                <div class="value"><?php echo $pesananPending; ?></div>
            </div>

            <div class="card">
                <div class="label">Pesanan Selesai</div>
                <div class="value"><?php echo $pesananSelesai; ?></div>
            </div>

            <div class="card">
                <div class="label">Total Pendapatan</div>
                <div class="value">Rp<?php echo number_format($pendapatan, 0, ",", "."); ?></div>
            </div>

        </div>

        <div class="table-card">

            <h2>Pesanan Terbaru</h2>

            <?php if (mysqli_num_rows($transaksiTerbaru) == 0) { ?>

                <div class="empty">Belum ada transaksi</div>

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
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($t = mysqli_fetch_assoc($transaksiTerbaru)) { ?>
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
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            <?php } ?>

        </div>

    </div>

</body>

</html>