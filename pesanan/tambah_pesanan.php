<?php
session_start();

$nama = $_POST['nama'] ?? '';
$harga = $_POST['harga'] ?? 0;
$gambar = $_POST['gambar'] ?? '';
$jumlah = 1;

if ($nama && $harga && $gambar) {
    $_SESSION['keranjang'][] = [
        'nama' => $nama,
        'harga' => (int)$harga,
        'gambar' => $gambar,
        'jumlah' => $jumlah
    ];
}

header('Location: pembayaran.php');
exit();
