<?php
include '../koneksi.php';

$menu_result = mysqli_query($conn, "SELECT id, nama FROM menu");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemesan = $_POST['nama_pemesan'];
    $menu_ids = $_POST['menu_id'];
    $jumlahs = $_POST['menu_jumlah'];

    foreach ($menu_ids as $index => $menu_id) {
        $jumlah = (int)$jumlahs[$index];
        if ($menu_id && $jumlah > 0) {
            mysqli_query($conn, "INSERT INTO pesanan (username, id_menu, jumlah) VALUES ('$nama_pemesan', '$menu_id', '$jumlah')");
        }
    }

    echo "<script>alert('Pesanan berhasil ditambahkan'); window.location='pesanan.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Pesanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: sans-serif;
      margin: 0;
      background-image: url('../img/bg.png');
    }
    .navbar {
      display: flex;
      overflow-x: auto;
      background-color: #ffe2d0;
      padding: 10px;
      border-bottom: 2px solid #ffa07a;
      position: sticky;
      top: 0;
    }
    .navbar a {
      color: #d94e3b;
      text-decoration: none;
      font-weight: bold;
      padding: 10px 20px;
      background: rgba(255, 255, 255, 0.85);
      margin-right: 10px;
      border-radius: 12px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    .container {
      max-width: 700px;
      margin: 20px auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #d94e3b;
    }
    .form-group {
      margin-bottom: 15px;
    }
    label {
      font-weight: bold;
      color: #b33c00;
      display: block;
      margin-bottom: 6px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ffa07a;
      border-radius: 8px;
    }
    button {
      background-color: #ffd966;
      border: none;
      padding: 12px;
      font-size: 1em;
      border-radius: 8px;
      color: #874e00;
      font-weight: bold;
      cursor: pointer;
      width: 100%;
      margin-top: 10px;
    }
    button:hover {
      background-color: #ffcc33;
    }
    .remove-btn {
      background-color: #ffa07a;
      margin-top: 5px;
    }
  </style>
  <script>
    function tambahMenu() {
      const container = document.getElementById('menu-container');
      const menuItem = document.querySelector('.menu-item');
      const clone = menuItem.cloneNode(true);
      clone.querySelectorAll('input, select').forEach(input => input.value = input.type === 'number' ? 1 : '');
      container.appendChild(clone);
    }

    function hapusMenu(btn) {
      const container = document.getElementById('menu-container');
      if (container.children.length > 1) {
        btn.parentNode.remove();
      } else {
        alert('Minimal satu menu wajib diisi!');
      }
    }
  </script>
</head>
<body>

<div class="navbar">
  <a href="admin.php">Home</a>
  <a href="pesanan.php">Pesanan</a>
  <a href="tambahpesanan.php">Tambah Pesanan</a>
  <a href="tambahpromo.php">Tambah Promo</a>
  <a href="tambahmenu.php">Tambah Menu</a>
</div>

<div class="container">
  <h2>Tambah Pesanan</h2>
  <form method="POST">
    <div class="form-group">
      <label>Nama Pemesan</label>
      <input type="text" name="nama_pemesan" required placeholder="Nama pemesan">
    </div>

    <div id="menu-container">
      <div class="menu-item">
        <div class="form-group">
          <label>Pilih Menu</label>
          <select name="menu_id[]" required>
            <option value="">-- Pilih Menu --</option>
            <?php
            mysqli_data_seek($menu_result, 0);
            while ($row = mysqli_fetch_assoc($menu_result)):
            ?>
              <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nama']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Jumlah</label>
          <input type="number" name="menu_jumlah[]" min="1" value="1" required>
        </div>

        <button type="button" class="remove-btn" onclick="hapusMenu(this)">Hapus Menu</button>
        <hr>
      </div>
    </div>

    <button type="button" onclick="tambahMenu()">+ Tambah Menu</button>
    <button type="submit">Simpan Pesanan</button>
  </form>
</div>

</body>
</html>
