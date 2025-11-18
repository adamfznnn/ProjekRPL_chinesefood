<?php
session_start();
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Menu Hot Plate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="menu.css">
</head>

<body>

<!-- Navbar -->
<div class="navbar">
  <img src="../img/logo.png" alt="Logo" style="height:40px; margin-right:10px;">
  <a href="../beranda.php">Home</a>
  <a href="menucumi.php">Menu</a>
  <a href="../keranjang/keranjang.php">Keranjang</a>
  <a href="../status.php">Status Pesanan</a>
</div>

<!-- Kategori -->
<div class="container mt-3">
  <div class="category-scroll text-center">
    <a href="menucumi.php" class="btn category-button">Cumi</a>
    <a href="menuhotplate.php" class="btn category-button active">Hot Plate</a>
    <a href="menukangkung.php" class="btn category-button">Kangkung</a>
    <a href="menuminum.php" class="btn category-button">Minum</a>
  </div>
</div>

<!-- Daftar Menu Hot Plate dari Database -->
<div class="container mt-4">
  <div class="row g-4 justify-content-center">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM menu WHERE kategori = 'hotplate'");
    while ($row = mysqli_fetch_assoc($result)):
    ?>
      <div class="col-6 col-md-3">
        <div class="card" onclick="showDetail('<?= htmlspecialchars($row['nama']) ?>', '<?= htmlspecialchars($row['deskripsi']) ?>', '<?= number_format($row['harga'], 0, ',', '.') ?>', '../uploads/<?= htmlspecialchars($row['gambar']) ?>')">
          <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>" />
          <div class="card-body d-flex justify-content-between align-items-center">
            <span class="small"><?= htmlspecialchars($row['nama']) ?></span>
            <form action="../keranjang/keranjang.php" method="post">
              <input type="hidden" name="nama" value="<?= htmlspecialchars($row['nama']) ?>">
              <input type="hidden" name="harga" value="<?= $row['harga'] ?>">
              <input type="hidden" name="jumlah" value="1">
              <input type="hidden" name="gambar" value="../uploads/<?= htmlspecialchars($row['gambar']) ?>">
              <button type="submit" class="cart-btn"><i class="bi bi-cart-fill"></i></button>
            </form>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Modal Detail Menu -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center">
        <img id="detailImage" src="" alt="Gambar Menu" class="img-fluid rounded mb-3" style="max-height: 200px;">
        <h6 id="detailName"></h6>
        <p id="detailDesc" class="text-muted small"></p>
        <strong id="detailPrice"></strong>
      </div>
    </div>
  </div>
</div>

<script>
  function showDetail(nama, deskripsi, harga, gambar) {
    document.getElementById("detailImage").src = gambar;
    document.getElementById("detailName").innerText = nama;
    document.getElementById("detailDesc").innerText = deskripsi;
    document.getElementById("detailPrice").innerText = "Rp " + harga;

    let modal = new bootstrap.Modal(document.getElementById("detailModal"));
    modal.show();
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
