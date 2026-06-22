<?php
include 'connection.php';

if (isset($_POST['register'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek username
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {

        echo "<script>
        alert('Username sudah digunakan!');
        </script>";
    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users(nama,username,password,role)
        VALUES(
        '$nama',
        '$username',
        '$passwordHash',
        'pelanggan'
        )";

        if (mysqli_query($conn, $query)) {

            echo "<script>
            alert('Registrasi berhasil!');
            window.location='login.php';
            </script>";
        } else {

            echo "<script>
            alert('Registrasi gagal!');
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Warmindo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI;
        }

        body {
            background: linear-gradient(160deg, #FAEEDA, #FAC775, #EF9F27);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 35px;
            border-radius: 20px;
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #412402;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #FAC775;
            border-radius: 10px;
            outline: none;
        }

        input:focus {
            border: 1px solid #EF9F27;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #EF9F27;
            color: #412402;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
        }

        button:hover {
            background: #BA7517;
            color: white;
        }

        p {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

        a {
            text-decoration: none;
            font-weight: bold;
            color: #633806;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>🍜 Register Warmindo</h2>

        <form method="POST">

            <input type="text" name="nama" placeholder="Nama Lengkap" required>

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="register">
                Daftar
            </button>

            <p>
                Sudah punya akun?
                <a href="login.php">
                    Login
                </a>
            </p>

        </form>

    </div>

</body>

</html>