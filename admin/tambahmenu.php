<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // Upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "../uploads/" . $gambar;

    if (move_uploaded_file($tmp, $folder)) {
        $query = "INSERT INTO menu (nama, kategori, deskripsi, harga, gambar)
                  VALUES ('$nama', '$kategori', '$deskripsi', '$harga', '$gambar')";
        mysqli_query($conn, $query);
        echo "<script>alert('Menu berhasil ditambahkan'); window.location='tambahmenu.php';</script>";
    } else {
        echo "<script>alert('Upload gambar gagal');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Menu</title>
  <style>
    body {
      font-family: sans-serif;
      background-image: url('../img/bg.png');
      padding: 20px;
    }
    .form-container {
      background: white;
      max-width: 600px;
      margin: auto;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
      color: #b33c00;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ffa07a;
      border-radius: 8px;
      font-size: 1em;
    }
    button {
      background-color: #ffd966;
      border: none;
      padding: 12px;
      font-size: 1em;
      width: 100%;
      border-radius: 8px;
      color: #874e00;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
    }
    button:hover {
      background-color: #ffcc33;
    }
  </style>
</head>
<body>

<div class="form-container">
  <!-- Tombol Kembali -->
  <a href="admin.php" style="text-decoration:none;">
    <button type="button" style="margin-bottom: 20px; background-color:#ccc; color:#333; border:none; padding:10px 16px; border-radius:8px; font-weight:bold; cursor:pointer;">
      ← Kembali ke Home
    </button>
  </a>

  <h2>Tambah Menu</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Nama Menu</label>
    <input type="text" name="nama" required>

    <label>Kategori</label>
    <select name="kategori" required>
      <option value="">-- Pilih Kategori --</option>
      <option value="cumi">Cumi</option>
      <option value="hotplate">Hot Plate</option>
      <option value="kangkung">Kangkung</option>
      <option value="minuman">Minuman</option>
    </select>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" placeholder="Tulis deskripsi menu..." required></textarea>

    <label>Harga (contoh: 15000)</label>
    <input type="number" name="harga" required min="0">

    <label>Gambar</label>
    <input type="file" name="gambar" accept="image/*" required>

    <button type="submit">Simpan Menu</button>
  </form>
</div>

</html>
