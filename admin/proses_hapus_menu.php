<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../connection.php";

if (isset($_GET['id'])) {

    $id_menu = (int) $_GET['id'];

    // Ambil data gambar
    $query = mysqli_query($conn,
        "SELECT gambar
         FROM menu
         WHERE id_menu = $id_menu");

    if (!$query) {
        die(mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        header("Location: kelola_menu.php?status=notfound");
        exit();
    }

    $gambar = $data['gambar'];
    $path   = __DIR__ . "/../gambar/" . $gambar;

    // Hapus detail transaksi yang memakai menu ini
    mysqli_query($conn,
        "DELETE FROM detail_transaksi
         WHERE id_menu = $id_menu");

    // Hapus menu
    $delete = mysqli_query($conn,
        "DELETE FROM menu
         WHERE id_menu = $id_menu");

    if (!$delete) {
        die("Gagal delete menu: " . mysqli_error($conn));
    }

    // Hapus file gambar setelah data berhasil dihapus
    if (!empty($gambar) && file_exists($path)) {
        unlink($path);
    }

    header("Location: kelola_menu.php?status=deleted");
    exit();

} else {

    header("Location: kelola_menu.php");
    exit();

}
?>