<?php
session_start();
include '../koneksi.php';

$total = 0;
$pesanan = [];

// Tambah item ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama']) && isset($_POST['harga'])) {
    $id = $_POST['nama'];
    $harga = (int)$_POST['harga'];
    $jumlah = (int)$_POST['jumlah'];
    $gambar = $_POST['gambar'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['jumlah'] += $jumlah;
    } else {
        $_SESSION['cart'][$id] = [
            'nama' => $id,
            'harga' => $harga,
            'jumlah' => $jumlah,
            'gambar' => $gambar
        ];
    }

    header("Location: keranjang.php");
    exit;
}

// Update jumlah item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $nama = $_POST['nama'];
    if ($_POST['aksi'] === 'tambah') {
        $_SESSION['cart'][$nama]['jumlah']++;
    } elseif ($_POST['aksi'] === 'kurang') {
        $_SESSION['cart'][$nama]['jumlah']--;
        if ($_SESSION['cart'][$nama]['jumlah'] <= 0) {
            unset($_SESSION['cart'][$nama]);
        }
    }
    header("Location: keranjang.php");
    exit;
}

$pesanan = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Keranjang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fffafc;
      font-family: sans-serif;
    }

    .navbar {
      border-bottom: 1px solid #f0b7a4;
      background-image: url('../img/bg2.png');
      display: flex;
      align-items: center;
      justify-content: left;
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

    .order-card {
      display: flex;
      align-items: center;
      background-color: #ffd6da;
      border-radius: 15px;
      padding: 10px;
      margin-bottom: 10px;
    }

    .order-card img {
      width: 60px;
      height: 60px;
      border-radius: 10px;
      object-fit: cover;
    }

    .item-info {
      flex-grow: 1;
      margin-left: 10px;
    }

    .item-info strong {
      font-size: 15px;
    }

    .text-danger {
      font-size: 14px;
    }

    .qty {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .qty button {
      background-color: #fff;
      border: none;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      font-weight: bold;
      color: #f44;
      line-height: 1;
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
      z-index: 100;
    }

    .bottom-bar .total {
      color: #e44;
      font-size: 18px;
    }

    .bottom-bar a {
      background-color: #ffe9b6;
      padding: 8px 20px;
      border-radius: 10px;
      color: black;
      text-decoration: none;
    }

    .btn-back {
      display: block;
      margin: 20px auto 10px;
      text-align: center;
      background: #ffe9b6;
      border: none;
      border-radius: 15px;
      padding: 8px 20px;
      text-decoration: none;
      color: #333;
    }

    .empty {
      text-align: center;
      font-weight: bold;
      color: #888;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <a class="navbar-brand" href="#"><img src="../img/logo.png" alt="Logo"></a>
  <div>
    <a href="../beranda.php" class="btn-nav">Home</a>
    <a href="../menu/menucumi.php" class="btn-nav">Menu</a>
    <a href="keranjang.php" class="btn-nav active">Keranjang</a>
  </div>
</nav>

<!-- Isi Halaman -->
<div class="container mt-4 mb-5 pb-5">
  <?php if (empty($pesanan)): ?>
    <p class="empty">Keranjang Anda kosong.</p>
  <?php else: ?>
    <?php foreach ($pesanan as $item): ?>
      <?php $total += $item['harga'] * $item['jumlah']; ?>
      <div class="order-card">
        <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
        <div class="item-info">
          <strong><?= htmlspecialchars($item['nama']) ?></strong><br>
          <span class="text-danger">Rp.<?= number_format($item['harga'], 0, ',', '.') ?></span>
        </div>
        <form action="" method="post" class="qty">
          <input type="hidden" name="nama" value="<?= htmlspecialchars($item['nama']) ?>">
          <button type="submit" name="aksi" value="kurang">−</button>
          <span><?= $item['jumlah'] ?>x</span>
          <button type="submit" name="aksi" value="tambah">+</button>
        </form>
      </div>
    <?php endforeach; ?>

    <a href="../menu/menucumi.php" class="btn-back">+ Tambah Menu Lain</a>
  <?php endif; ?>
</div>

<?php if (!empty($pesanan)): ?>
<?php $_SESSION['total'] = $total; ?>
<!-- Bottom Bar -->
<!-- Bottom Bar -->
<div class="bottom-bar">
  <div class="total">Total: Rp.<?= number_format($total, 0, ',', '.') ?></div>
  <a href="pembayaran.php" class="btn btn-warning">Bayar</a>
</div>
<?php endif; ?>

</body>
</html>
