<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || empty($_SESSION['cart'])) {
    header("Location: keranjang.php");
    exit;
}

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}


$username = $_SESSION['username'];
$cart = $_SESSION['cart'];
$total = 0;

if (isset($_POST['kirim'])) {
    $metode = mysqli_real_escape_string($conn, $_POST['metode']);
    $pilihan = mysqli_real_escape_string($conn, $_POST['pilihan']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $isi_pesanan = mysqli_real_escape_string($conn, json_encode($cart));
    $tanggal = date("Y-m-d H:i:s");

    if (empty($metode) || empty($pilihan)) {
        echo "<script>alert('Metode dan pilihan harus dipilih.');</script>";
    } else {
        $query = "INSERT INTO pesanan (username, isi_pesanan, metode, pilihan, catatan, status_notifikasi, status_pesanan, tanggal)
                  VALUES ('$username', '$isi_pesanan', '$metode', '$pilihan', '$catatan', 'baru', 'Menunggu Konfirmasi', '$tanggal')";

        if (mysqli_query($conn, $query)) {
            unset($_SESSION['cart']);
            echo "<script>alert('Pesanan berhasil dikirim!'); window.location='../beranda.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menyimpan pesanan.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fffafc;
      font-family: sans-serif;
    }

    .navbar {
      background-color: #fdd0c7;
      border-bottom: 1px solid #f0b7a4;
    }

    .navbar-brand img {
      height: 40px;
    }

    .btn-nav {
      background-color: #fff8f4;
      border: none;
      border-radius: 12px;
      padding: 6px 16px;
      text-decoration: none;
      color: #b55;
      font-weight: 500;
      transition: 0.2s;
    }

    .btn-nav:hover {
      background-color: #ffe2d7;
      color: #c22;
    }

    .btn-nav.active {
      color: #e22;
      font-weight: bold;
      background-color: #ffe6dc;
    }

    .card-pembayaran {
      background-color: #ffd6da;
      border-radius: 15px;
      padding: 15px;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .card-pembayaran img {
      width: 60px;
      height: 60px;
      border-radius: 10px;
      object-fit: cover;
    }

    .form-select, textarea, select {
      background-color: #fff3d4;
      border-radius: 12px;
      border: 1px solid #ccc;
      padding: 10px;
      margin-top: 8px;
      width: 100%;
    }

    label {
      font-weight: 500;
      margin-top: 15px;
    }

    .bottom-bar {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #ffe2e0;
      padding: 10px 20px;
      font-weight: bold;
      z-index: 1000;
    }

    .bottom-bar .total {
      color: #e44;
      font-size: 18px;
    }

    .bottom-bar button {
      background-color: #ffe9b6;
      padding: 8px 20px;
      border-radius: 10px;
      border: none;
      font-weight: bold;
    }

    .container {
      padding-bottom: 80px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar p-3 d-flex justify-content-between align-items-center">
  <a class="navbar-brand" href="#"><img src="../img/logo.png" alt="Logo"></a>
  <div>
    <a href="../beranda.php" class="btn-nav">Home</a>
    <a href="../menu/menucumi.php" class="btn-nav">Menu</a>
    <a href="keranjang.php" class="btn-nav">Keranjang</a>
    <a href="pembayaran.php" class="btn-nav active">Pembayaran</a>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-4">
  <h4 class="mb-4">Pesanan anda</h4>

  <?php foreach ($cart as $item): ?>
    <?php $total += $item['harga'] * $item['jumlah']; ?>
    <div class="card-pembayaran">
      <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
      <div>
        <strong><?= htmlspecialchars($item['nama']) ?></strong><br>
        <span class="text-danger">Rp.<?= number_format($item['harga'], 0, ',', '.') ?></span><br>
        <small><?= $item['jumlah'] ?>x</small>
      </div>
    </div>
  <?php endforeach; ?>

  <form method="POST">
    <label for="metode">Metode Pembayaran</label>
    <select name="metode" class="form-select" required>
      <option value="">Pilih metode pembayaran</option>
      <option value="CASH">CASH</option>
      <option value="QRIS">QRIS</option>
    </select>

    <label for="pilihan">Silakan Pilih</label>
    <select name="pilihan" class="form-select" required>
      <option value="">Pilih tempat</option>
      <option value="Makan di Tempat">Makan di Tempat</option>
      <option value="Take Away">Take Away</option>
    </select>

    <label for="catatan">Tinggalkan Pesan (jika ada)</label>
    <textarea name="catatan" rows="3" placeholder="Contoh: tidak pedas, es sedikit..."></textarea>

    <!-- Tombol Bayar -->
    <div class="bottom-bar">
      <div class="total">Rp.<?= number_format($total, 0, ',', '.') ?></div>
      <button type="submit" name="kirim">Bayar</button>
    </div>
  </form>
</div>

</body>
</html>
