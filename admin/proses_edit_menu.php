<?php
include "../connection.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_menu   = $_POST['id_menu'];
    $nama_menu = $_POST['nama_menu'];
    $kategori  = $_POST['kategori'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];


    $gambar = $_POST['gambar_lama'];


    if (!empty($_FILES['gambar']['name'])) {

        $folder = __DIR__ . "/../gambar/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $namaFile = time() . "_" . $_FILES['gambar']['name'];
        $tmpFile  = $_FILES['gambar']['tmp_name'];

        if (move_uploaded_file($tmpFile, $folder . $namaFile)) {
            $gambar = $namaFile;
        }
    }


    $query = "UPDATE menu SET
        nama_menu = '$nama_menu',
        kategori = '$kategori',
        harga = '$harga',
        stok = '$stok',
        deskripsi = '$deskripsi',
        gambar = '$gambar'
        WHERE id_menu = '$id_menu'
    ";

    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: kelola_menu.php?status=updated");
        exit();
    } else {
        die("Gagal update: " . mysqli_error($conn));
    }

} else {
    header("Location: kelola_menu.php");
    exit();
}
?>