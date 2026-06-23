<?php
include 'cek_admin.php';
include 'connection.php';

$edit = false;
$data = [
  'id_menu'   => '',
  'nama_menu' => '',
  'kategori'  => 'Makanan',
  'harga'     => '',
  'gambar'    => '',
  'stok'      => '',
  'deskripsi' => '',
];

if (isset($_GET['id'])) {

  $id_menu = (int)$_GET['id'];

  $stmt = mysqli_prepare($conn, "SELECT * FROM menu WHERE id_menu = ?");
  mysqli_stmt_bind_param($stmt, "i", $id_menu);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Menu tidak ditemukan!'); window.location='kelola_menu.php';</script>";
    exit();
  }

  $data = mysqli_fetch_assoc($result);
  $edit = true;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?php echo $edit ? 'Edit Menu' : 'Tambah Menu'; ?></title>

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
      background: #FAEEDA;
      color: #412402;
    }

    nav {
      background: #EF9F27;
      padding: 20px;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
    }

    .container {
      width: 90%;
      max-width: 600px;
      margin: 30px auto;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 20px;
      border: 1px solid #FAC775;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #FAC775;
      border-radius: 10px;
      font-family: Poppins, sans-serif;
      font-size: 15px;
    }

    .preview {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
      display: block;
    }

    .btn-group {
      display: flex;
      gap: 10px;
    }

    button,
    .btn-cancel {
      flex: 1;
      padding: 15px;
      border: none;
      font-size: 16px;
      font-weight: bold;
      border-radius: 15px;
      cursor: pointer;
      text-align: center;
      text-decoration: none;
    }

    button {
      background: #EF9F27;
      color: #412402;
    }

    button:hover {
      background: #BA7517;
      color: white;
    }

    .btn-cancel {
      background: #eee;
      color: #412402;
    }

    .btn-cancel:hover {
      background: #ddd;
    }
  </style>

</head>

<body>

  <nav>
    🍜 <?php echo $edit ? 'Edit Menu' : 'Tambah Menu Baru'; ?>
  </nav>

  <div class="container">

    <div class="card">

      <form action="<?php echo isset($_GET['id']) ? 'proses_edit_menu.php' : 'proses_tambah_menu.php'; ?>" method="POST" enctype="multipart/form-data">

        <?php if ($edit) { ?>
          <input type="hidden" name="id_menu" value="<?php echo $data['id_menu']; ?>">
          <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($data['gambar']); ?>">
        <?php } ?>

        <label for="nama_menu">Nama Menu</label>
        <input type="text" id="nama_menu" name="nama_menu"
          value="<?php echo htmlspecialchars($data['nama_menu']); ?>" required>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
          <?php foreach (['Makanan', 'Minuman', 'Snack'] as $kat) { ?>
            <option value="<?php echo $kat; ?>" <?php echo $data['kategori'] == $kat ? 'selected' : ''; ?>>
              <?php echo $kat; ?>
            </option>
          <?php } ?>
        </select>

        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" min="0"
          value="<?php echo htmlspecialchars($data['harga']); ?>" required>

        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
          value="<?php echo htmlspecialchars($data['stok']); ?>" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi"
          rows="3"><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>

        <label for="gambar">Gambar Menu</label>

        <?php if ($edit && $data['gambar']) { ?>
          <?php
            $img = !empty($data['gambar']) ? "../gambar/" . $data['gambar'] : "../gambar/default.png";
            ?>
            <img class="preview" src="<?php echo $img; ?>" alt="">
        <?php } ?>

        <input type="file" id="gambar" name="gambar" accept="image/*" <?php echo $edit ? '' : 'required'; ?>>

        <?php if ($edit) { ?>
          <small style="display:block; margin-bottom:15px; color:#854F0B;">
            Kosongkan jika tidak ingin mengganti gambar.
          </small>
        <?php } ?>

        <div class="btn-group">
          <a href="kelola_menu.php" class="btn-cancel">Batal</a>
          <button type="submit"><?php echo $edit ? 'Simpan Perubahan' : 'Tambah Menu'; ?></button>
        </div>

      </form>

    </div>

  </div>

</body>

</html>