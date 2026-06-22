<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

include 'connection.php';
$id_user = $_SESSION['id_user'];

$sql = "SELECT nama FROM users WHERE id_user = $id_user";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$nama = $row['nama'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ulasan Tempat</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body { 
            background-color: #FAEEDA; 
            padding-bottom: 100px; 
        }

        .navbar { 
            background:#EF9F27;
            padding:15px 8%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:fixed;
            top:0;
            width:100%;
            z-index:1000;
            box-shadow:none;
        }

        .user{
            font-weight:bold;
            color:#412402;
        }

        .app-name { 
            font-size:25px;
            font-weight:bold;
            color:#412402;
        }

        /* .navbar span {
            color: #412402;
            font-weight: bold;
            margin-left: auto; /* Memaksa teks selamat datang bergeser ke kanan */
            margin-right: 20px; /* Memberi jarak antara teks nama dan tombol logout */
         */

        .logout { 
            /* Hapus display: none agar tombol langsung muncul dari awal */
            z-index: 1001;
            display: inline-block; 
        }

        .logout a{
            background:#633806 !important;
            padding:8px 15px !important;
            color:white !important;
            text-decoration:none;
            border-radius:20px;
            /* font-weight:bold; */
            border:none !important;
}

        .btn-danger {
            background-color: #633806 !important;
            border-color: #633806 !important;
            color: white !important;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 20px;
            transition: 0.3s;
        }

        .btn-danger:hover {
            background-color: #412402 !important;
            border-color: #412402 !important;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
        }

        .box { 
            width: 100% !important; 
            height: auto !important;
            background-color: white; 
            box-shadow: 0px 4px 10px rgba(0,0,0,0.05); 
            margin-bottom: 25px; 
            padding: 20px; 
            border-radius: 15px;
            border: 1px solid #FAC775;
        }

        .form-control {
            resize: none;
            border-radius: 10px;
            border: 1px solid #FAC775;
            padding: 12px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #EF9F27;
            box-shadow: 0 0 0 0.2rem rgba(239, 159, 39, 0.25);
        }

        /* BUTTON POST */
        .btn-info {
            background-color: #EF9F27 !important;
            border-color: #EF9F27 !important;
            color: #412402 !important;
            font-weight: bold;
            padding: 10px 25px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-info:hover {
            background-color: #BA7517 !important;
            border-color: #BA7517 !important;
            color: white !important;
        }

        /* TOMBOL LIKE & DELETE DI POSTINGAN BEKAS MODUL */
        .btn-secondary, .btn-primary, button[onclick*="delete"], button[onclick*="hapus"], #post-content button {
            background-color: #EF9F27 !important;
            border-color: #EF9F27 !important;
            color: #412402 !important;
            font-weight: bold !important;
            border-radius: 10px !important;
            padding: 6px 15px !important;
            transition: 0.3s;
            margin-right: 5px;
        }

        .btn-secondary:hover, .btn-primary:hover, button[onclick*="delete"]:hover, #post-content button:hover {
            background-color: #BA7517 !important;
            border-color: #BA7517 !important;
            color: white !important;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 12px;
            border-top: 2px solid #FAC775;
            z-index: 1000;
        }

        .bottom-nav a {
            text-decoration: none;
            color: #854F0B;
            text-align: center;
            font-size: 14px;
        }

        .active {
            color: #EF9F27;
            font-weight: bold;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script type="text/javascript" src="ajax.js"></script>

    <script type="text/javascript">
        
    </script>
</head>
<body onload="ambilPost()">

    <div class="navbar">
        <div class="app-name">🍜 Warmindo Asrama</div>
        
        <span class="user">Selamat datang di ulasan kami, <?php echo htmlspecialchars($nama); ?>!</span>
        
        <div id="logout" class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- UTAMA CONTENT -->
    <div class="container" id="container" style="margin-top: 110px;">
        <div class="box">
            <form id="postForm">
                <textarea id="content" name="content" class="form-control" rows="3" placeholder="Tulis sesuatu atau berikan feedback ulasan tentang kami..." maxlength="255"></textarea>
                <br>
                <button type="button" style="float:right;" class="btn btn-info btn-sm" onclick="buatPost()">POST</button>
                <div style="clear: both;"></div>
            </form>
        </div>
        
        <!-- Wadah penampung postingan dinamis dari AJAX -->
        <div id="post-content"></div>
    </div>

    <!-- NAVBAR BAWAH -->
    <div class="bottom-nav">
        <a href="menu.php">
            🍜
            <br>
            Menu
        </a>

        <a href="cart.php">
            🛒
            <br>
            Cart
        </a>

        <a href="history.php">
            📋
            <br>
            History
        </a>

        <a href="ulasan.php" class="active">
            💬
            <br>
            Ulasan Tempat
        </a>
    </div>

</body>
</html>