<?php
session_start();
include "cek_pelanggan.php";
include "connection.php";

$id = (int)$_GET['id'];

$stmt = mysqli_prepare(
$conn,
"SELECT
m.nama_menu,
d.qty,
d.harga,
d.subtotal
FROM detail_transaksi d
JOIN menu m
ON d.id_menu=m.id_menu
WHERE d.id_transaksi=?"
);

mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Pesanan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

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

nav{
    background:#EF9F27;
    padding:20px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:22px;
    font-weight:bold;
}

.back-btn{
    background:#6B3C00;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:25px;
}

.container{
    width:90%;
    max-width:900px;
    margin:40px auto;
}

h1{
    text-align:center;
    margin-bottom:30px;
    font-size:42px;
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

.total{
    margin-top:20px;
    text-align:right;
    font-size:22px;
    font-weight:bold;
    color:#412402;
}

.kosong{
    text-align:center;
    padding:40px;
    color:#854F0B;
    font-size:20px;
}

</style>
</head>

<body>

<nav>
    <div class="logo">
        📄 Detail Pesanan
    </div>

    <a href="history.php" class="back-btn">
        ← History
    </a>
</nav>

<div class="container">

    <h1>Detail Pesanan</h1>

    <div class="card">

        <?php
        $grand_total = 0;

        if(mysqli_num_rows($query) > 0){
        ?>

        <table>

            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>

            <?php while($row=mysqli_fetch_assoc($query)){ 

                $grand_total += $row['subtotal'];
            ?>

            <tr>
                <td><?= htmlspecialchars($row['nama_menu']) ?></td>

                <td><?= $row['qty'] ?></td>

                <td>
                    Rp <?= number_format($row['harga'],0,",",".") ?>
                </td>

                <td>
                    Rp <?= number_format($row['subtotal'],0,",",".") ?>
                </td>
            </tr>

            <?php } ?>

        </table>

        <div class="total">
            Total : Rp <?= number_format($grand_total,0,",",".") ?>
        </div>

        <?php } else { ?>

        <div class="kosong">
            Detail pesanan tidak ditemukan
        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>