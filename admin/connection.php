<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "warmindo";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database error!");
}
