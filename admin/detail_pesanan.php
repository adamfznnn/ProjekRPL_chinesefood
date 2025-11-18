<?php
include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
if (isset($_POST['update_status'])) {
    $status = $_POST['status_pesanan'];
    mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status' WHERE id = '$id'");
    echo "<script>alert('Status diperbarui'); window.location='notifikasi.php';</script>";
}
?>

<h2>Detail Pesanan</h2>
<p><strong>Nama:</strong> <?= $data['nama'] ?></p>
<p><strong>Tanggal:</strong> <?= $data['tanggal'] ?></p>
<p><strong>Menu:</strong> <?= $data['menu'] ?></p>
<p><strong>Jumlah:</strong> <?= $data['jumlah'] ?></p>
<p><strong>Catatan:</strong> <?= $data['catatan'] ?></p>

<a href="admin.php">⬅ Kembali</a>
<form method="post">
    <label>Update Status:</label>
    <select name="status_pesanan">
        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
        <option value="Diproses">Diproses</option>
        <option value="Selesai">Selesai</option>
        <option value="Dibatalkan">Dibatalkan</option>
    </select>
    <button type="submit" name="update_status">Update</button>
</form>

