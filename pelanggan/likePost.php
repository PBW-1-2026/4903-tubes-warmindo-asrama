<?php  
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

$id_user = $_SESSION['id_user'];
$id_post = intval($_GET['id']);

if ($id_post > 0) {
    // 1. CEK: Apakah user ini sudah pernah like postingan ini sebelumnya?
    $check_sql = "SELECT * FROM likes WHERE id_user = $id_user AND id_post = $id_post";
    $check_result = mysqli_query($conn, $check_sql);

    // PERBAIKAN: Jika BELUM PERNAH (sama dengan 0), baru jalankan perintah INSERT
    if (mysqli_num_rows($check_result) == 0) {
        $sql = "INSERT INTO likes (id_user, id_post) VALUES ($id_user, $id_post)";
        mysqli_query($conn, $sql);
    }
    // Jika sudah pernah (> 0), kodingan langsung dilewati tanpa menghapus apa pun
}
?>