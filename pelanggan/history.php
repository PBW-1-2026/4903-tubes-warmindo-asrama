<?php
session_start();
include "cek_pelanggan.php";
include "connection.php";

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];

$stmt = mysqli_prepare(
$conn,
"SELECT *
 FROM transaksi
 WHERE id_user=?
 ORDER BY tanggal DESC"
);

mysqli_stmt_bind_param($stmt,"i",$id_user);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>History Pesanan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

.user-info{
    margin-left:auto;
    margin-right:30px;
    font-weight:bold;
    color:#412402;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins;
}

body{
    background:#F4ECDD;
    color:#412402;
}

/* Navbar */

nav{
    background:#EF9F27;
    padding:15px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size: 25px;
    font-weight: bold;
    color: #412402;
}

.user{
    font-weight:bold;
    color:#412402;
}

.logout{
    background:#633806;
    padding:8px 15px;
    color:white;
    text-decoration:none;
    border-radius:20px;
}

.menu-btn{
    background:#6B3C00;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:25px;
}

/* Content */

.container{
    width:90%;
    max-width:900px;
    margin:40px auto;
}

h1{
    text-align:center;
    margin-bottom:30px;
    font-size:48px;
}

.card{
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#EF9F27;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

.detail-btn{
    background:#EF9F27;
    color:white;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
}

.detail-btn:hover{
    background:#BA7517;
}

.kosong{
    text-align:center;
    font-size:22px;
    color:#854F0B;
    padding:50px;
}

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 12px;
            border-top: 2px solid #FAC775;
            z-index: 1000;
        }

        .bottom-nav a {
            text-decoration: none;
            color: #854F0B;
            text-align: center;
            font-size: 14px;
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

    <span class="user">Selamat datang di history kamu,<?php echo htmlspecialchars($nama); ?>!</span>
    <!-- <a href="menu.php" class="menu-btn">
        ← Menu
    </a> -->
    <a href="logout.php" class="logout">
     Logout
    </a>
</nav>

<div class="container">

    <h1>Riwayat Pesanan</h1>

    <div class="card">

       

        <?php if(mysqli_num_rows($query) > 0){ ?>

        <table>

            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>

            <?php while($row=mysqli_fetch_assoc($query)){ ?>

            <tr>
                <td><?= $row['id_transaksi']; ?></td>

                <td><?= $row['tanggal']; ?></td>

                <td>
                    Rp <?= number_format($row['total_harga'],0,",","."); ?>
                </td>

                <td><?= $row['status']; ?></td>

                <td>
                    <a class="detail-btn"
                       href="detail_history.php?id=<?= $row['id_transaksi']; ?>">
                        Lihat
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

        <div class="kosong">
            Belum ada riwayat pesanan
        </div>

        <?php } ?>

    </div>

</div>

    <div class="bottom-nav">
        <a href="menu.php">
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

        <a href="ulasan_tempat.php" class="active">
            💬
            <br>
            Ulasan Tempat
        </a>
    </div>

</body>
</html>