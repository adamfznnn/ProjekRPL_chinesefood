<?php
include '../koneksi.php';
session_start();


$dataPesanan = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");

if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status_pesanan'];

    mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status' WHERE id = '$id'");
    echo "<script>alert('Status diperbarui'); window.location='admin.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
  <style>
    body { font-family: sans-serif; background-color: #fff5e6; margin: 0; }

    .navbar {
      display: flex; align-items: center;
      background: #ffe2d0;
      padding: 10px;
      border-bottom: 2px solid #ffa07a;
    }

    .navbar a {
      margin-right: 15px; 
      color: #b33; 
      font-weight: bold;
      text-decoration: none; 
      background: #fff; 
      padding: 8px 12px;
      border-radius: 10px;
    }

    /* Tombol logout merah */
    .logout-btn {
      margin-left: auto; /* Taruh di kanan */
      background: #ff4d4d !important;
      color: white !important;
      border-radius: 10px;
      padding: 8px 14px;
      font-weight: bold;
    }

    .container { padding: 20px; }

    .card {
      background: #fff; padding: 15px; margin-bottom: 20px;
      border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .card h3 { margin-top: 0; color: #cc3300; }

    .card ul { margin-top: 10px; }

    .btn { 
      background: orange; 
      color: white; 
      padding: 8px 16px; 
      border: none; 
      border-radius: 8px; 
      cursor: pointer; 
    }

    select { padding: 5px; border-radius: 6px; }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <a href="admin.php">Home</a>
  <a href="tambahpesanan.php">Tambah Pesanan</a>
  <a href="tambahpromo.php">Tambah Promo</a>
  <a href="tambahmenu.php">Tambah Menu</a>

  <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- Konten -->
<div class="container">
  <h2>Daftar Pesanan</h2>

  <?php while ($row = mysqli_fetch_assoc($dataPesanan)): 
    $items = json_decode($row['isi_pesanan'], true);
  ?>
    <div class="card">
      <h3>Pesanan #<?= $row['id'] ?> (<?= $row['username'] ?>)</h3>
      <p><strong>Tanggal:</strong> <?= $row['tanggal'] ?></p>
      <p><strong>Status Saat Ini:</strong> <?= $row['status_pesanan'] ?></p>

      <ul>
        <?php foreach ($items as $item): ?>
          <li><?= $item['nama'] ?> (<?= $item['jumlah'] ?>x) - Rp <?= number_format($item['harga']) ?></li>
        <?php endforeach; ?>
      </ul>

      <form method="POST" style="margin-top: 10px;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <label>Perbarui Status:</label>
        <select name="status_pesanan" required>
          <option value="">-- Pilih --</option>
          <option value="Menunggu Konfirmasi" <?= $row['status_pesanan'] == 'Menunggu Konfirmasi' ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
          <option value="Diproses" <?= $row['status_pesanan'] == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
          <option value="Selesai" <?= $row['status_pesanan'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
          <option value="Dibatalkan" <?= $row['status_pesanan'] == 'Dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
        </select>
        <button type="submit" name="update_status" class="btn">Update</button>
      </form>
    </div>
  <?php endwhile; ?>
</div>

</body>
</html>
