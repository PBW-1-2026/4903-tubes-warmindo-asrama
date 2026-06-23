<?php
session_start();
include "../connection.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_menu = $_POST['nama_menu'];
    $kategori  = $_POST['kategori'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

   $gambar = "";

if (!empty($_FILES['gambar']['name'])) {

    $folder = __DIR__ . "/../gambar/";

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0777, true)) {
            die("Gagal membuat folder gambar");
        }
    }

    $namaFile = time() . "_" . basename($_FILES['gambar']['name']);
    $tmpFile  = $_FILES['gambar']['tmp_name'];

    if (move_uploaded_file($tmpFile, $folder . $namaFile)) {
        $gambar = $namaFile;
    } else {
        die("Upload gagal (permission Mac/XAMPP)");
    }
}


    $query = "INSERT INTO menu 
    (nama_menu, kategori, harga, gambar, stok, deskripsi)
    VALUES 
    ('$nama_menu', '$kategori', '$harga', '$gambar', '$stok', '$deskripsi')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: kelola_menu.php?status=success");
        exit();
    } else {
        die("Gagal insert ke database: " . mysqli_error($conn));
    }

} else {
    header("Location: kelola_menu.php?status=error");
    exit();
}
?>