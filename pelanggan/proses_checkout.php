<?php
session_start();
include "connection.php";

if (!isset($_SESSION['id_user'])) {
    header("location:login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:cart.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Ambil & validasi input
$nama_pemesan = trim($_POST['nama_pemesan'] ?? '');
$nomor_meja   = (int)($_POST['nomor_meja'] ?? 0);
$metode       = $_POST['metode_pembayaran'] ?? '';
$catatan      = trim($_POST['catatan'] ?? '');

$metode_valid = ['Cash', 'QRIS', 'Dana', 'OVO', 'GoPay'];

if ($nama_pemesan === '' || $nomor_meja <= 0 || !in_array($metode, $metode_valid)) {
    echo "<script>
    alert('Data pemesanan tidak valid!');
    window.location='form_pesanan.php';
    </script>";
    exit();
}

// Ambil isi cart
$stmt = mysqli_prepare($conn, "
  SELECT cart.id_menu, cart.qty, menu.harga
  FROM cart
  JOIN menu ON cart.id_menu = menu.id_menu
  WHERE cart.id_user = ?
");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "<script>
    alert('Keranjang masih kosong!');
    window.location='cart.php';
    </script>";
    exit();
}

$items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $subtotal = $row['harga'] * $row['qty'];
    $total += $subtotal;
    $items[] = [
        'id_menu'  => $row['id_menu'],
        'qty'      => $row['qty'],
        'harga'    => $row['harga'],
        'subtotal' => $subtotal,
    ];
}

// Mulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Simpan ke tabel transaksi
    $stmt = mysqli_prepare($conn, "
    INSERT INTO transaksi
      (id_user, nama_pemesan, nomor_meja, catatan, metode_pembayaran, total_harga, status)
    VALUES (?, ?, ?, ?, ?, ?, 'Pending')
  ");
    mysqli_stmt_bind_param(
        $stmt,
        "isissi",
        $id_user,
        $nama_pemesan,
        $nomor_meja,
        $catatan,
        $metode,
        $total
    );
    mysqli_stmt_execute($stmt);

    $id_transaksi = mysqli_insert_id($conn);

    // Simpan detail transaksi
    $stmt = mysqli_prepare($conn, "
    INSERT INTO detail_transaksi (id_transaksi, id_menu, qty, harga, subtotal)
    VALUES (?, ?, ?, ?, ?)
  ");

    foreach ($items as $item) {
        mysqli_stmt_bind_param(
            $stmt,
            "iiiii",
            $id_transaksi,
            $item['id_menu'],
            $item['qty'],
            $item['harga'],
            $item['subtotal']
        );
        mysqli_stmt_execute($stmt);
    }

    // Kosongkan cart user
    $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);

    header("location:checkout.php?id=" . $id_transaksi);
    exit();
} catch (Exception $e) {

    mysqli_rollback($conn);
    echo "Gagal membuat transaksi: " . htmlspecialchars($e->getMessage());
    exit();
}
