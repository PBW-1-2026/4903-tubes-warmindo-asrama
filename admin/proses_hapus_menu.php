<?php
include "../connection.php";

if (isset($_GET['id'])) {

    $id_menu = (int) $_GET['id'];

    $update = mysqli_query($conn,
        "UPDATE menu
         SET stok = 0
         WHERE id_menu = $id_menu");

    if ($update) {

        header("Location: kelola_menu.php?status=stok_habis");
        exit();

    } else {

        die("Gagal update stok: " . mysqli_error($conn));

    }

} else {

    header("Location: kelola_menu.php");
    exit();

}
?>