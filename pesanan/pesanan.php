<?php
session_start();
$pesanan = $_SESSION['keranjang'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff;
      padding-bottom: 80px;
    }

    .order-card {
      background-color: #ffd8d8;
      border-radius: 15px;
      padding: 10px;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }

    .order-card img {
      width: 60px;
      height: 60px;
      border-radius: 10px;
      object-fit: cover;
      margin-right: 10px;
    }

    .dropdown-custom, .radio-custom, textarea {
      background-color: #FFEBC2;
      border: none;
      border-radius: 10px;
      padding: 10px;
      width: 100%;
      margin-bottom: 15px;
    }

    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: #FFEBC2;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
    }

    .footer span {
      font-weight: bold;
      background-color: #FFEBC2;
    }

    .btn-pay {
      background-color: black;
      color: white;
      border: none;
      padding: 10px 25px;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <div class="container py-3">
    <h5>Pesanan Anda</h5>
    <?php foreach ($pesanan as $item): ?>
      <?php $total += $item['harga'] * $item['jumlah']; ?>
      <div class="order-card">
        <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
        <div>
          <div><strong><?= htmlspecialchars($item['nama']) ?></strong></div>
          <div class="text-danger">Rp.<?= number_format($item['harga'], 0, ',', '.') ?></div>
        </div>
        <div class="ms-auto"><?= $item['jumlah'] ?>x</div>
      </div>
    <?php endforeach; ?>

    <h5 class="mt-4">Metode Pembayaran</h5>
    <select class="dropdown-custom">
      <option>Bayar di Tempat</option>
      <option>Transfer Bank</option>
    </select>

    <h5 class="mt-4">Pilih tempat makan</h5>
    <select class="dropdown-custom">
      <option>Take Away</option>
      <option>Makan Di Tempat</option>
    </select>

    <h5>Tinggalkan Pesan (jika ada)</h5>
    <textarea rows="3" class="form-control" placeholder="Contoh: Tidak pedas, sambal dipisah"></textarea>
  </div>

  <div class="footer">
    <span>Rp.<?= number_format($total, 0, ',', '.') ?></span>
    <button class="btn-pay">Bayar</button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>