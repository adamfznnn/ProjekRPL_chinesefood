<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_akhir = $_POST['tanggal_akhir'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "../uploads/";

    move_uploaded_file($tmp, $folder . $gambar);

    $query = "INSERT INTO promo (judul, deskripsi, gambar, tanggal_mulai, tanggal_akhir)
              VALUES ('$judul', '$deskripsi', '$gambar', '$tanggal_mulai', '$tanggal_akhir')";

    mysqli_query($conn, $query);

    // Redirect ke halaman home admin
    echo "<script>alert('Promo berhasil ditambahkan'); window.location.href='admin.php';</script>";
    exit();
}

if (isset($_POST['cancel'])) {
    // Redirect ke halaman home admin
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Promo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url('../img/bg.png');
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      background: #ffffff;
      margin: 50px auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #d94e3b;
    }

    label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
      color: #333;
    }

    input[type="text"],
    input[type="date"],
    input[type="file"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
      background: #fffefc;
    }

    textarea {
      height: 100px;
      resize: vertical;
    }

    .btn-container {
      display: flex;
      gap: 10px;
      margin-top: 20px;
    }

    .btn-container input[type="submit"],
    .btn-container input[type="submit"].cancel {
      flex: 1;
      padding: 12px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      font-size: 16px;
      border: none;
      transition: 0.3s;
    }

    .btn-container input[type="submit"] {
      background-color: #ffa64d;
      color: white;
    }

    .btn-container input[type="submit"]:hover {
      background-color: #e68a00;
    }

    .btn-container input[type="submit"].cancel {
      background-color: #ccc;
      color: #333;
    }

    .btn-container input[type="submit"].cancel:hover {
      background-color: #aaa;
    }

    @media (max-width: 600px) {
      .container {
        margin: 20px;
        padding: 20px;
      }

      .btn-container {
        flex-direction: column;
      }

      .cancel-btn {
        background-color: #e0e0e0;
        color: #444;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
      }

      .cancel-btn:hover {
        background-color: #c2c2c2;
        transform: scale(1.02);
      }

    }
  </style>
</head>
<body>

<div class="container">
  <h2>Tambah Promo Baru</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Judul Promo:</label>
    <input type="text" name="judul" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" required></textarea>

    <label>Gambar:</label>
    <input type="file" name="gambar" accept="image/*" required>

    <label>Tanggal Mulai:</label>
    <input type="date" name="tanggal_mulai" required>

    <label>Tanggal Akhir:</label>
    <input type="date" name="tanggal_akhir" required>

    <div class="btn-container">
    <input type="submit" name="submit" value="Tambah Promo">
    <button type="button" class="cancel-btn" onclick="window.location.href='admin.php'">
      ← Batal / Kembali
    </button>
    </div>

  </form>
</div>

</body>
</html>
