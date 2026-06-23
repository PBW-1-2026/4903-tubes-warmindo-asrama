<?php
include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == "admin") {
                header("Location: admin/index.php");
            } else {
                header("Location: pelanggan/menu.php");
            }
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Poppins, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .6);
            z-index: -1;
        }

        .container {
            width: 380px;
            padding: 40px;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, .2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        }

        .logo {
            text-align: center;
            font-size: 60px;
            margin-bottom: 10px;
        }

        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #ddd;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .input-box {
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            outline: none;
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-size: 15px;
        }

        .input-box input::placeholder {
            color: #eee;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #ffb100;
            color: #222;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px #ffb100;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #fff;
        }

        .footer a {
            color: #ffb100;
            text-decoration: none;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>
    <div class="overlay"></div>
    <div class="container">

        <div class="logo">
            🍜
        </div>

        <h1>Warmindo Asrama</h1>

        <div class="subtitle">
            Login untuk mulai memesan makanan favoritmu
        </div>

        <form method="POST">

            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button class="btn" type="submit">
                Masuk
            </button>

        </form>

        <div class="footer">
            Belum punya akun?
            <a href="register.php">
                Daftar
            </a>
        </div>

    </div>

</body>

</html>