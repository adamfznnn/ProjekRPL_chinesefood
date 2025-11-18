<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
$q = mysqli_query($conn, "SELECT * FROM pesanan WHERE username = '$username' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Status Pesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fff9f3;
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      margin-top: 40px;
    }
    .table thead {
      background-color: #fdd0c7;
    }
    .btn-refresh {
      background-color: #ffc107;
      color: black;
      font-weight: 600;
    }
    .status {
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <h2 class="mb-4 text-center">📦 Status Pesanan Anda</h2>

  <div class="d-flex justify-content-end mb-3">
    <a href="" class="btn btn-refresh">🔄 Refresh Status</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Menu</th>
          <th>Jumlah</th>
          <th>Catatan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $adaData = false;
        while ($row = mysqli_fetch_assoc($q)):
          $items = json_decode($row['isi_pesanan'], true);
          foreach ($items as $item):
            $adaData = true;
        ?>
          <tr>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= htmlspecialchars($item['nama']) ?></td>
            <td><?= $item['jumlah'] ?>x</td>
            <td><?= $item['catatan'] ?? '-' ?></td>
            <td class="status text-<?= $row['status_pesanan'] == 'Selesai' ? 'success' : ($row['status_pesanan'] == 'Diproses' ? 'warning' : 'danger') ?>">
              <?= $row['status_pesanan'] ?>
            </td>
          </tr>
        <?php 
          endforeach;
        endwhile;

        if (!$adaData): ?>
          <tr><td colspan="5">Belum ada pesanan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="text-center mt-4">
    <a href="beranda.php" class="btn btn-secondary">⬅️ Kembali ke Beranda</a>
  </div>
</div>

</body>
</html>
