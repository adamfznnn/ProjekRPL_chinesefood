<?php
include '../koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Notifikasi Pesanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    body {
      margin: 0;
      font-family: sans-serif;
      background-color: #fff5e6;
    }

    /* NAVBAR */
    .navbar {
      display: flex;
      overflow-x: auto;
      white-space: nowrap;
      background-image: url('img/bg2.png');
      background-size: cover;
      background-position: center;
      padding: 10px;
      border-bottom: 2px solid #ffa07a;
      position: sticky;
      top: 0;
      z-index: 10;
      scrollbar-width: none;
    }

    .navbar::-webkit-scrollbar {
      display: none;
    }

    .navbar a {
      display: inline-block;
      color: #d94e3b;
      text-decoration: none;
      font-weight: bold;
      padding: 10px 20px;
      margin-right: 10px;
      border-radius: 12px;
      background-color: rgba(255, 255, 255, 0.85);
      white-space: nowrap;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
      transition: 0.2s;
      flex-shrink: 0;
    }

    .navbar a:hover {
      background-color: rgba(255, 255, 255, 1);
      transform: scale(1.05);
    }

    .container {
      padding: 15px;
    }

    .page-title {
      font-size: 1.6em;
      font-weight: bold;
      text-align: center;
      color: #d94e3b;
      margin: 15px 0;
    }

    /* CARD PESANAN */
    .order-box {
      background-color: white;
      border-radius: 10px;
      padding: 15px;
      margin: 10px 0;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .order-title {
      font-size: 1.2em;
      font-weight: bold;
      color: #d94e3b;
    }

    .order-info {
      color: #555;
      font-size: 0.95em;
      margin: 4px 0;
    }

    .order-items {
      margin-top: 12px;
      background-color: #fff9e6;
      padding: 12px;
      border-radius: 8px;
      font-size: 1em;
    }

    .order-items b {
      color: #b33c00;
    }

    @media (max-width: 480px) {
      .order-box {
        padding: 12px;
      }
      .navbar a {
        padding: 8px 14px;
        font-size: 0.9em;
      }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
  <a href="admin.php">Home</a>
  <a href="pesanan.php">Pesanan</a>
  <a href="tambahpesanan.php">Tambah Pesanan</a>
  <a href="tambahpromo.php">Tambah Promo</a>
</div>

<div class="container">

  <div class="page-title">Daftar Pesanan</div>

  <?php while ($row = mysqli_fetch_assoc($result)): ?>

  <div class="order-box">
    <div class="order-title">Pesanan ID: <?= $row['id'] ?></div>

    <div class="order-info"><b>Username:</b> <?= $row['username'] ?></div>
    <div class="order-info"><b>Tanggal:</b> <?= $row['tanggal'] ?></div>
    <div class="order-info"><b>Metode:</b> <?= $row['metode'] ?></div>
    <div class="order-info"><b>Pilihan:</b> <?= $row['pilihan'] ?></div>
    <div class="order-info"><b>Catatan:</b> <?= $row['catatan'] ?></div>

    <div class="order-items">
      <b>Daftar Item:</b><br><br>

      <?php
      // Format lama: {"Nama Menu": {"nama": "...", "harga": "...", "qty": "..."}}
      $items = json_decode($row['isi_pesanan'], true);

      if (!is_array($items)) {
          echo "<i>Data pesanan tidak valid</i>";
      } else {
          foreach ($items as $menuName => $data) {

              $nama = isset($data['nama']) ? $data['nama'] : $menuName;
              $qty  = isset($data['qty']) ? $data['qty'] : 1;

              echo "- {$nama} x {$qty}<br>";
          }
      }
      ?>
    </div>
  </div>

  <?php endwhile; ?>

</div>

</body>
</html>
