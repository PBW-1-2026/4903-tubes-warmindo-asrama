<?php
// Pastikan session sudah dimulai sebelum file ini di-include
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: ../login.php");
    exit();
}
