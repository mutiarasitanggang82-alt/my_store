<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: ../login.php"); exit; }
include '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head><title>Pesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-dark bg-dark px-3"><a href="dashboard.php" class="navbar-brand">← Dashboard</a><a href="../logout.php" class="btn btn-danger btn-sm">Logout</a></nav>
<div class="container mt-4"><h3>Daftar Pesanan</h3>
<table class="table table-bordered mt-3"><tr><th>Nama</th><th>Produk</th><th>Jumlah</th><th>Total</th><th>Alamat</th><th>Tanggal</th></tr>
<?php while($r = mysqli_fetch_assoc($data)){ ?>
<tr><td><?php echo $r['nama_pembeli']; ?></td><td><?php echo $r['nama_produk']; ?></td><td><?php echo $r['jumlah']; ?></td><td>Rp <?php echo number_format($r['total']); ?></td><td><?php echo $r['alamat']; ?></td><td><?php echo $r['tanggal']; ?></td></tr>
<?php } ?></table></div></body></html>