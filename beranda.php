<?php
include 'koneksi.php';
$tanggal_hari_ini = date('Y-m-d');
?>

<!DOCTYPE html>
<html>
<head>
  <title>Beranda</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: sans-serif;
      background-color: #fff5e6;
    }

    .navbar {
      display: flex;
      align-items: center;
      background-image: url('img/bg2.png');
      background-size: cover;
      background-position: center;
      padding: 10px;
      border-bottom: 2px solid #ffa07a;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .navbar-logo {
      flex-shrink: 0;
      margin-right: 15px;
      position: relative;
      cursor: pointer;
    }

    .navbar-logo img {
      height: 40px;
    }

    /* --- DROPDOWN LOGOUT --- */
    .logout-dropdown {
      position: absolute;
      top: 55px;
      left: 0;
      background: white;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
      padding: 10px 15px;
      display: none;
      z-index: 50;
    }

    .logout-dropdown a {
      text-decoration: none;
      color: #d94e3b;
      font-weight: bold;
    }
    /* --- END DROPDOWN --- */

    .navbar-links {
      display: flex;
      overflow-x: auto;
      white-space: nowrap;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }

    .navbar-links::-webkit-scrollbar {
      display: none;
    }

    .navbar-links a {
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

    .navbar-links a:hover {
      background-color: rgba(255, 255, 255, 1);
      transform: scale(1.05);
    }

    .container {
      padding: 15px;
    }

    .slider-container {
      max-width: 100%;
      aspect-ratio: 16 / 9;
      overflow: hidden;
      position: relative;
      border-radius: 12px;
    }

    .slider-track {
      display: flex;
      width: 300vw;
      animation: slide 12s infinite;
      transition: transform 0.5s ease-in-out;
    }

    .slide {
      width: 100vw;
      flex-shrink: 0;
    }

    .slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      border-radius: 12px;
    }

    @keyframes slide {
      0%   { transform: translateX(0); }
      33%  { transform: translateX(0); }
      34%  { transform: translateX(-100vw); }
      66%  { transform: translateX(-100vw); }
      67%  { transform: translateX(-200vw); }
      99%  { transform: translateX(-200vw); }
      100% { transform: translateX(0); }
    }

    .section-title {
      font-size: 1.2em;
      font-weight: bold;
      margin-top: 30px;
      margin-bottom: 10px;
      color: #b33c00;
    }

    .promo-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .promo-card {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      width: 300px;
      transition: transform 0.3s;
    }

    .promo-card:hover {
      transform: scale(1.03);
    }

    .promo-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .promo-card-content {
      padding: 15px;
    }

    .promo-card-content h3 {
      margin-top: 0;
      color: #d94e3b;
    }

    .promo-card-content p {
      font-size: 14px;
      color: #555;
    }

    .promo-card-content small {
      display: block;
      margin-top: 10px;
      color: #999;
    }

    .footer {
      margin-top: 40px;
      text-align: center;
      color: #ff9900;
      font-weight: bold;
    }

    .footer a {
      color: inherit;
      text-decoration: none;
    }

    .footer img {
      height: 24px;
      vertical-align: middle;
      margin-right: 5px;
    }

    @media (max-width: 400px) {
      .navbar-links a {
        flex: 1 1 45%;
        font-size: 0.9em;
      }
      .promo-grid {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">

    <!-- Logo -->
    <div class="navbar-logo" id="logoMenu">
      <img src="img/logo.png" alt="Logo">
    </div>

    <!-- Dropdown Logout -->
    <div id="logoutDropdown" class="logout-dropdown">
      <a href="logout.php">Logout</a>
    </div>

    <!-- Links -->
    <div class="navbar-links">
      <a href="beranda.php">Home</a>
      <a href="menu/menucumi.php">Menu</a>
      <a href="keranjang/keranjang.php">Keranjang</a>
      <a href="status.php">Status Pesanan</a>
    </div>
  </div>

  <!-- Container -->
  <div class="container">

    <!-- Slider -->
    <div class="slider-container">
      <div class="slider-track">
        <div class="slide"><img src="img/promo.jpg" alt="Promo 1"></div>
        <div class="slide"><img src="img/promo1.1.jpg" alt="Promo 2"></div>
        <div class="slide"><img src="img/promo1.2.jpg" alt="Promo 3"></div>
      </div>
    </div>

    <!-- Promo Section -->
    <div class="section-title">Promo Hari Ini</div>
    <div class="promo-grid">

      <?php
      $query = mysqli_query($conn, "SELECT * FROM promo 
          WHERE '$tanggal_hari_ini' BETWEEN tanggal_mulai AND tanggal_akhir");

      while ($row = mysqli_fetch_assoc($query)) {
          echo "<div class='promo-card'>";
          echo "<img src='uploads/" . $row['gambar'] . "' alt='Promo'>";
          echo "<div class='promo-card-content'>";
          echo "<h3>" . htmlspecialchars($row['judul']) . "</h3>";
          echo "<p>" . htmlspecialchars($row['deskripsi']) . "</p>";
          echo "<small>Berlaku: " . $row['tanggal_mulai'] . " - " . $row['tanggal_akhir'] . "</small>";
          echo "</div></div>";
      }
      ?>

    </div>

    <!-- Footer -->
    <div class="footer">
      Follow us: <br><br>
      <a href="https://www.instagram.com/chinesefood_mbaklinna?igsh=MXFjN29jd3o3Z2k0eg==" target="_blank">
        <img src="img/logoig.jpg" alt="Instagram">
        @chinesefood_mbaklinna
      </a>
    </div>

  </div>

  <!-- JS: Toggle Dropdown -->
  <script>
    const logo = document.getElementById("logoMenu");
    const dropdown = document.getElementById("logoutDropdown");

    logo.addEventListener("click", function () {
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function (e) {
      if (!logo.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = "none";
      }
    });
  </script>

</body>
</html>
